<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'pharmacy_id', 'phone', 'avatar', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function medicineOrders()
    {
        return $this->hasMany(MedicineOrder::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isPharmacist(): bool { return $this->role === 'pharmacist'; }
    public function isDoctor(): bool { return $this->role === 'doctor'; }
    public function isPatient(): bool { return $this->role === 'patient'; }

    /**
     * Whether this user is allowed to open a conversation with $other.
     * Kept intentionally conservative — messaging is scoped to people you
     * have an actual relationship with on the platform, not open to anyone
     * emailing anyone.
     */
    public function canMessage(User $other): bool
    {
        if ($this->id === $other->id) {
            return false;
        }

        // Admins can reach, and be reached by, anyone.
        if ($this->isAdmin() || $other->isAdmin()) {
            return true;
        }

        // Pharmacist <-> pharmacist at a different pharmacy.
        if ($this->isPharmacist() && $other->isPharmacist()) {
            return $this->pharmacy_id && $other->pharmacy_id && $this->pharmacy_id !== $other->pharmacy_id;
        }

        // Pharmacist <-> doctor: open, they routinely need to coordinate on prescriptions.
        if (($this->isPharmacist() && $other->isDoctor()) || ($this->isDoctor() && $other->isPharmacist())) {
            return true;
        }

        // Pharmacist <-> patient: only once that patient has ordered from the pharmacist's pharmacy.
        if ($this->isPharmacist() && $other->isPatient()) {
            return $this->pharmacy_id
                && MedicineOrder::where('user_id', $other->id)
                    ->where('pharmacy_id', $this->pharmacy_id)
                    ->exists();
        }
        if ($this->isPatient() && $other->isPharmacist()) {
            return $other->canMessage($this);
        }

        // Doctor <-> patient: open, same as before — patients can message a
        // doctor to ask questions even before booking an appointment.
        if (($this->isDoctor() && $other->isPatient()) || ($this->isPatient() && $other->isDoctor())) {
            return true;
        }

        return false;
    }
}
