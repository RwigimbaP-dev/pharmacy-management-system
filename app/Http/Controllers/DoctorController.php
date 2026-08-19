<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::with('user')
            ->when($request->specialization, fn ($q) => $q->where('specialization', $request->specialization))
            ->where('is_verified', true)
            ->paginate(15);

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:10|confirmed',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'license_number' => 'required|string|unique:doctors,license_number',
            'consultation_fee' => 'required|numeric|min:0',
            'bio' => 'nullable|string',
            'available_days' => 'nullable|array',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'doctor',
            'phone' => $validated['phone'] ?? null,
        ]);

        Doctor::create([
            'user_id' => $user->id,
            'specialization' => $validated['specialization'],
            'license_number' => $validated['license_number'],
            'consultation_fee' => $validated['consultation_fee'],
            'bio' => $validated['bio'] ?? null,
            'available_days' => $validated['available_days'] ?? [],
            'start_time' => $validated['start_time'] ?? '09:00',
            'end_time' => $validated['end_time'] ?? '17:00',
            'is_verified' => $request->user()->isAdmin(), // auto-verify if created by admin
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor profile created.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('user');
        return view('doctors.show', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isDoctor() && $user->doctor?->id === $doctor->id), 403);

        $validated = $request->validate([
            'specialization' => 'sometimes|string|max:255',
            'consultation_fee' => 'sometimes|numeric|min:0',
            'bio' => 'nullable|string',
            'available_days' => 'nullable|array',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'is_verified' => 'sometimes|boolean',
        ]);

        // Verification status is a trust/compliance flag — only an admin may change it.
        if (! $user->isAdmin()) {
            unset($validated['is_verified']);
        }

        $doctor->update($validated);

        return back()->with('success', 'Doctor profile updated.');
    }
}
