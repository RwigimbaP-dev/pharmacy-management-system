<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Appointment::with(['doctor.user', 'patient.user']);

        $query = match ($user->role) {
            'doctor' => $query->where('doctor_id', $user->doctor->id),
            'patient' => $query->where('patient_id', $user->patient->id),
            default => $query, // admin/pharmacist see all
        };

        $appointments = $query->orderByDesc('appointment_date')->paginate(15);

        return view('appointments.index', compact('appointments'));
    }

    public function create(Doctor $doctor)
    {
        // Return doctor's already-booked slots so the UI can grey them out
        $bookedSlots = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', '>=', now())
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['appointment_date', 'appointment_time']);

        return view('appointments.create', compact('doctor', 'bookedSlots'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $patient = $request->user()->patient;

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
            'fee' => $doctor->consultation_fee,
            'status' => 'pending',
        ]);

        // Redirect straight into payment for the consultation fee
        return redirect()->route('payments.checkout', [
            'type' => 'appointment',
            'id' => $appointment->id,
        ]);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled,no_show',
        ]);

        $this->authorize('update', $appointment); // AppointmentPolicy: only the assigned doctor/admin

        $appointment->update($validated);

        return back()->with('success', 'Appointment status updated.');
    }
}
