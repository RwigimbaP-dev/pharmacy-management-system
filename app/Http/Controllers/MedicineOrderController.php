<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\MedicineOrderItem;
use App\Models\Pharmacy;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MedicineOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = MedicineOrder::where('user_id', $request->user()->id)
            ->where('status', '!=', 'cart')
            ->with(['items.medicine', 'pharmacy'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * A patient may be shopping at more than one pharmacy at once, so this
     * shows every active cart, each scoped to its own pharmacy.
     */
    public function cart(Request $request)
    {
        $orders = MedicineOrder::where('user_id', $request->user()->id)
            ->where('status', 'cart')
            ->with(['items.medicine', 'pharmacy'])
            ->get();

        return view('cart.index', compact('orders'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $medicine = Medicine::findOrFail($validated['medicine_id']);

        if ($medicine->quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        // Pharmacy is derived from the medicine itself, never trusted from the client.
        $order = MedicineOrder::firstOrCreate(
            ['user_id' => $request->user()->id, 'pharmacy_id' => $medicine->pharmacy_id, 'status' => 'cart'],
            ['order_number' => 'ORD-' . strtoupper(uniqid())]
        );

        $item = MedicineOrderItem::firstOrNew([
            'medicine_order_id' => $order->id,
            'medicine_id' => $medicine->id,
        ]);
        $item->quantity = ($item->quantity ?? 0) + $validated['quantity'];
        $item->unit_price = $medicine->unit_price;
        $item->subtotal = $item->quantity * $medicine->unit_price;
        $item->save();

        $order->update(['total_amount' => $order->items()->sum('subtotal')]);

        return redirect()->route('cart.index')->with('success', "{$medicine->name} added to cart.");
    }

    public function updateCartItem(Request $request, MedicineOrderItem $item)
    {
        abort_unless($item->order->user_id === $request->user()->id && $item->order->status === 'cart', 403);

        $validated = $request->validate(['quantity' => 'required|integer|min:1']);

        if ($item->medicine->quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        $item->update([
            'quantity' => $validated['quantity'],
            'subtotal' => $validated['quantity'] * $item->unit_price,
        ]);
        $item->order->update(['total_amount' => $item->order->items()->sum('subtotal')]);

        return back()->with('success', 'Cart updated.');
    }

    public function removeCartItem(Request $request, MedicineOrderItem $item)
    {
        abort_unless($item->order->user_id === $request->user()->id && $item->order->status === 'cart', 403);

        $order = $item->order;
        $item->delete();
        $order->update(['total_amount' => $order->items()->sum('subtotal')]);

        return back()->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request, MedicineOrder $order)
    {
        abort_unless($order->user_id === $request->user()->id && $order->status === 'cart', 403);

        $order->load('items.medicine');

        if ($order->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'This cart is empty.']);
        }

        $validated = $request->validate([
            'delivery_address' => 'required|string|max:500',
            'prescription_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        DB::transaction(function () use ($order, $validated, $request) {
            foreach ($order->items as $item) {
                if ($item->medicine->is_prescription_required && empty($validated['prescription_file'])) {
                    abort(422, "A prescription upload is required for {$item->medicine->name}.");
                }
                $item->medicine->decrement('quantity', $item->quantity);
            }

            $path = $request->hasFile('prescription_file')
                ? $request->file('prescription_file')->store('prescriptions', 'private')
                : null;

            $order->update([
                'delivery_address' => $validated['delivery_address'],
                'prescription_file' => $path,
            ]);
        });

        return redirect()->route('payments.checkout', ['type' => 'order', 'id' => $order->id]);
    }

    /**
     * Order list for pharmacists/admins. Pharmacists only ever see orders
     * placed at their own pharmacy; admins see everything and can filter.
     */
    public function manage(Request $request)
    {
        $user = $request->user();

        $orders = MedicineOrder::where('status', '!=', 'cart')
            ->with(['user', 'items', 'payment', 'pharmacy'])
            ->when($user->isPharmacist(), fn ($q) => $q->where('pharmacy_id', $user->pharmacy_id))
            ->when($user->isAdmin() && $request->pharmacy_id, fn ($q) => $q->where('pharmacy_id', $request->pharmacy_id))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('order_number', 'like', "%{$request->search}%")
                        ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$request->search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pharmacies = $user->isAdmin() ? Pharmacy::orderBy('name')->get() : collect();

        return view('orders.manage.index', compact('orders', 'pharmacies'));
    }

    public function manageShow(Request $request, MedicineOrder $order)
    {
        $this->authorizeOwnPharmacy($request, $order);

        $order->load(['user', 'items.medicine', 'payment', 'pharmacy']);

        $history = AuditLog::where('model_type', MedicineOrder::class)
            ->where('model_id', $order->id)
            ->latest()
            ->get();

        return view('orders.manage.show', compact('order', 'history'));
    }

    public function prescription(Request $request, MedicineOrder $order)
    {
        $this->authorizeOwnPharmacy($request, $order);

        abort_unless($order->prescription_file, 404);

        return Storage::disk('private')->download($order->prescription_file);
    }

    public function updateStatus(Request $request, MedicineOrder $order)
    {
        $this->authorizeOwnPharmacy($request, $order);

        $validated = $request->validate([
            'status' => 'required|in:processing,shipped,delivered,cancelled',
        ]);

        if ($validated['status'] === 'cancelled' && $order->status !== 'cancelled') {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $before = $item->medicine->quantity;
                    $after = $before + $item->quantity;
                    $item->medicine->update(['quantity' => $after]);

                    StockTransaction::create([
                        'medicine_id' => $item->medicine_id,
                        'user_id' => auth()->id(),
                        'type' => 'in',
                        'quantity' => $item->quantity,
                        'quantity_before' => $before,
                        'quantity_after' => $after,
                        'reason' => "Restock — order #{$order->order_number} cancelled",
                        'reference_no' => 'CANCEL-' . $order->order_number,
                    ]);
                }
                $order->update(['status' => 'cancelled']);
            });

            return back()->with('success', 'Order cancelled and stock restored.');
        }

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Order status updated.');
    }

    /**
     * A pharmacist may only manage orders placed at their own pharmacy.
     */
    private function authorizeOwnPharmacy(Request $request, MedicineOrder $order): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $order->pharmacy_id === $user->pharmacy_id, 403);
    }
}
