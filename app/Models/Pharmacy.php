<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'address', 'city', 'phone',
        'email', 'license_number', 'logo', 'is_active', 'created_by',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }

    public function pharmacists()
    {
        return $this->hasMany(User::class)->where('role', 'pharmacist');
    }

    public function orders()
    {
        return $this->hasMany(MedicineOrder::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
