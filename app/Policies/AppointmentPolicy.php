<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'doctor' && $user->doctor->id === $appointment->doctor_id)
            || ($user->role === 'patient' && $user->patient->id === $appointment->patient_id);
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'doctor' && $user->doctor->id === $appointment->doctor_id);
    }
}
