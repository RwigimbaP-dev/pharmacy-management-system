<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'doctor_id', 'appointment_date', 'appointment_time',
        'status', 'reason', 'notes', 'fee', 'is_paid',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'is_paid' => 'boolean',
            'fee' => 'decimal:2',
            // Doctor's clinical notes are sensitive -> encrypted at rest
            'notes' => 'encrypted',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function payment()
    {
        return $this->morphOne(Payment::class, 'payable');
    }
}
