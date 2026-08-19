<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin/pharmacist analytics dashboard: revenue, inventory health,
 * appointment volume. Pharmacists only ever see their own pharmacy's
 * numbers; admins see the whole platform.
 */
class ReportController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $pharmacyId = $user->isPharmacist() ? $user->pharmacy_id : null;

        $from = $request->date('from') ?? now()->subDays(30);
        $to = $request->date('to') ?? now();

        // Revenue from medicine orders only (a pharmacist has no visibility
        // into appointment/consultation revenue, which belongs to doctors).
        $orderRevenueQuery = Payment::where('payments.status', 'paid')
            ->where('payments.payable_type', MedicineOrder::class)
            ->whereBetween('payments.created_at', [$from, $to])
            ->when($pharmacyId, function ($q) use ($pharmacyId) {
                $q->whereIn('payments.payable_id', MedicineOrder::where('pharmacy_id', $pharmacyId)->pluck('id'));
            });

        $revenue = (clone $orderRevenueQuery)
            ->selectRaw('DATE(payments.created_at) as date, SUM(payments.amount) as total')
            ->groupBy('date')->orderBy('date')->get();

        $totalRevenue = (clone $orderRevenueQuery)->sum('payments.amount');

        // Appointment volume is a platform-wide/doctor concern, not meaningful per-pharmacy.
        $appointmentsByStatus = $user->isAdmin()
            ? Appointment::whereBetween('appointment_date', [$from, $to])
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')->pluck('total', 'status')
            : collect();

        $topMedicines = DB::table('medicine_order_items')
            ->join('medicines', 'medicines.id', '=', 'medicine_order_items.medicine_id')
            ->join('medicine_orders', 'medicine_orders.id', '=', 'medicine_order_items.medicine_order_id')
            ->when($pharmacyId, fn ($q) => $q->where('medicines.pharmacy_id', $pharmacyId))
            ->where('medicine_orders.status', '!=', 'cart')
            ->select('medicines.name', DB::raw('SUM(medicine_order_items.quantity) as total_sold'))
            ->groupBy('medicines.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $medicineScope = fn ($q) => $pharmacyId ? $q->where('pharmacy_id', $pharmacyId) : $q;

        $lowStockCount = $medicineScope(Medicine::lowStock())->count();
        $expiringCount = $medicineScope(Medicine::expiringSoon())->count();
        $expiredCount = $medicineScope(Medicine::expired())->count();

        $ordersCount = MedicineOrder::whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cart')
            ->when($pharmacyId, fn ($q) => $q->where('pharmacy_id', $pharmacyId))
            ->count();

        return view('reports.dashboard', compact(
            'revenue', 'totalRevenue', 'appointmentsByStatus', 'topMedicines',
            'lowStockCount', 'expiringCount', 'expiredCount', 'ordersCount', 'from', 'to'
        ));
    }

    /**
     * Export the current inventory as CSV for offline auditing.
     * Pharmacists only get their own pharmacy's stock.
     */
    public function exportInventoryCsv(Request $request)
    {
        $user = $request->user();

        $medicines = Medicine::with(['category', 'pharmacy'])
            ->when($user->isPharmacist(), fn ($q) => $q->where('pharmacy_id', $user->pharmacy_id))
            ->get();

        $isAdmin = $user->isAdmin();

        return response()->streamDownload(function () use ($medicines, $isAdmin) {
            $out = fopen('php://output', 'w');
            $header = ['Name', 'Category', 'Quantity', 'Reorder Level', 'Unit Price', 'Expiry Date'];
            if ($isAdmin) {
                array_splice($header, 1, 0, ['Pharmacy']);
            }
            fputcsv($out, $header);

            foreach ($medicines as $m) {
                $row = [$m->name, $m->category->name ?? '-', $m->quantity, $m->reorder_level, $m->unit_price, optional($m->expiry_date)->toDateString()];
                if ($isAdmin) {
                    array_splice($row, 1, 0, [$m->pharmacy->name ?? '-']);
                }
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'inventory-report-' . now()->format('Y-m-d') . '.csv');
    }
}
