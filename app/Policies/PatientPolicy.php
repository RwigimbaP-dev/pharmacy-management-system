<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'pharmacist', 'doctor'], true);
    }

    public function view(User $user, Patient $patient): bool
    {
        if ($user->role === 'admin' || $user->role === 'pharmacist') {
            return true;
        }

        if ($user->role === 'doctor') {
            // doctors may only view patients they have an appointment or conversation with
            return $patient->appointments()->where('doctor_id', $user->doctor->id)->exists();
        }

        return $user->id === $patient->user_id;
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->role === 'admin' || $user->id === $patient->user_id;
    }
}
