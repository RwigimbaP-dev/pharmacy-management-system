<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ChatConversation;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\Patient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $stats = [];
        $recentAppointments = collect();

        if ($user->role === 'admin') {
            $stats['medicines'] = Medicine::count();
            $stats['low_stock'] = Medicine::lowStock()->count();
            $stats['expiring_soon'] = Medicine::expiringSoon()->count();
            $stats['pending_orders'] = MedicineOrder::where('status', 'placed')->count();
            $stats['pharmacies'] = \App\Models\Pharmacy::count();
            $stats['doctors'] = Doctor::count();
            $stats['patients'] = Patient::count();
        }

        if ($user->role === 'pharmacist') {
            $stats['medicines'] = Medicine::where('pharmacy_id', $user->pharmacy_id)->count();
            $stats['low_stock'] = Medicine::where('pharmacy_id', $user->pharmacy_id)->lowStock()->count();
            $stats['expiring_soon'] = Medicine::where('pharmacy_id', $user->pharmacy_id)->expiringSoon()->count();
            $stats['pending_orders'] = MedicineOrder::where('pharmacy_id', $user->pharmacy_id)->where('status', 'placed')->count();
        }

        if (in_array($user->role, ['admin', 'pharmacist', 'doctor'], true)) {
            $stats['appointments_today'] = Appointment::whereDate('appointment_date', today())->count();
        }

        if ($user->role === 'doctor' && $user->doctor) {
            $recentAppointments = Appointment::with('patient.user')
                ->where('doctor_id', $user->doctor->id)
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->limit(5)
                ->get();
        }

        if ($user->role === 'patient' && $user->patient) {
            $stats['upcoming_appointments'] = Appointment::where('patient_id', $user->patient->id)
                ->whereDate('appointment_date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
            $stats['active_orders'] = MedicineOrder::where('user_id', $user->id)
                ->where('status', '!=', 'cart')
                ->count();

            $recentAppointments = Appointment::with('doctor.user')
                ->where('patient_id', $user->patient->id)
                ->whereDate('appointment_date', '>=', today())
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->limit(5)
                ->get();
        }

        $stats['unread_messages'] = ChatConversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->withCount(['messages' => fn ($q) => $q->where('sender_id', '!=', $user->id)->where('is_read', false)])
            ->get()->sum('messages_count');

        return view('dashboard.index', compact('stats', 'recentAppointments'));
    }
}
