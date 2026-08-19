<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Pharmacy;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@pharmacy.test',
            'password' => Hash::make('ChangeMe!2024'),
            'role' => 'admin',
        ]);

        // Pharmacy
        $pharmacy = Pharmacy::create([
            'name' => 'Kigali Central Pharmacy',
            'slug' => 'kigali-central-pharmacy',
            'description' => 'Full-service community pharmacy in the heart of Kigali.',
            'city' => 'Kigali',
            'address' => 'KN 4 Ave, Kigali',
            'phone' => '+250 788 000 000',
            'email' => 'contact@kigalicentral.test',
            'license_number' => 'PH-RW-0001',
            'is_active' => true,
        ]);

        // Pharmacist
        $pharmacistUser = User::create([
            'name' => 'Head Pharmacist',
            'email' => 'pharmacist@pharmacy.test',
            'password' => Hash::make('ChangeMe!2024'),
            'role' => 'pharmacist',
            'pharmacy_id' => $pharmacy->id,
        ]);

        // Categories & supplier
        $category = Category::create(['name' => 'Analgesics', 'description' => 'Pain relief medication']);
        $supplier = Supplier::create(['name' => 'MediSupply Ltd', 'email' => 'sales@medisupply.test']);

        Medicine::create([
            'pharmacy_id' => $pharmacy->id,
            'name' => 'Paracetamol 500mg',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'unit_price' => 2.50,
            'cost_price' => 1.20,
            'quantity' => 500,
            'reorder_level' => 50,
            'expiry_date' => now()->addYear(),
            'is_prescription_required' => false,
        ]);

        // Doctor
        $doctorUser = User::create([
            'name' => 'Dr. Jane Mugisha',
            'email' => 'doctor@pharmacy.test',
            'password' => Hash::make('ChangeMe!2024'),
            'role' => 'doctor',
        ]);
        Doctor::create([
            'user_id' => $doctorUser->id,
            'specialization' => 'General Practice',
            'license_number' => 'LIC-00123',
            'consultation_fee' => 20,
            'available_days' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_verified' => true,
        ]);

        // Patient
        $patientUser = User::create([
            'name' => 'John Doe',
            'email' => 'patient@pharmacy.test',
            'password' => Hash::make('ChangeMe!2024'),
            'role' => 'patient',
        ]);
        Patient::create([
            'user_id' => $patientUser->id,
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
    }
}
