<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'specialization', 'license_number', 'consultation_fee',
        'bio', 'available_days', 'start_time', 'end_time', 'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'available_days' => 'array',
            'is_verified' => 'boolean',
            'consultation_fee' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function conversations()
    {
        return $this->hasMany(ChatConversation::class);
    }
}
