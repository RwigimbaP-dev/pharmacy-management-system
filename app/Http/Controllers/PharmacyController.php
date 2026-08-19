<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PharmacyController extends Controller
{
    public function index(Request $request)
    {
        $pharmacies = Pharmacy::withCount('medicines')
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('is_active', true))
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->city, fn ($q) => $q->where('city', $request->city))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $cities = Pharmacy::where('is_active', true)->whereNotNull('city')->distinct()->pluck('city');

        return view('pharmacies.index', compact('pharmacies', 'cities'));
    }

    public function show(Request $request, Pharmacy $pharmacy)
    {
        abort_unless($pharmacy->is_active || $request->user()->isAdmin(), 404);

        $medicines = $pharmacy->medicines()
            ->where('is_active', true)
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pharmacies.show', compact('pharmacy', 'medicines'));
    }

    public function create()
    {
        return view('pharmacies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'license_number' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            // Optional: create the pharmacy's first pharmacist account in the same step.
            'pharmacist_name' => 'nullable|string|max:255|required_with:pharmacist_email',
            'pharmacist_email' => 'nullable|email|unique:users,email|required_with:pharmacist_name',
            'pharmacist_password' => 'nullable|string|min:10|required_with:pharmacist_email',
        ]);

        $slug = Str::slug($validated['name']);
        $original = $slug;
        $i = 1;
        while (Pharmacy::where('slug', $slug)->exists()) {
            $slug = "{$original}-" . $i++;
        }

        $logoPath = $request->hasFile('logo') ? $request->file('logo')->store('pharmacy-logos', 'public') : null;

        $pharmacy = Pharmacy::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'license_number' => $validated['license_number'] ?? null,
            'logo' => $logoPath,
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        if (! empty($validated['pharmacist_email'])) {
            User::create([
                'name' => $validated['pharmacist_name'],
                'email' => $validated['pharmacist_email'],
                'password' => Hash::make($validated['pharmacist_password']),
                'role' => 'pharmacist',
                'pharmacy_id' => $pharmacy->id,
            ]);
        }

        return redirect()->route('pharmacies.show', $pharmacy)->with('success', "{$pharmacy->name} has been registered.");
    }

    public function edit(Request $request, Pharmacy $pharmacy)
    {
        $this->authorizePharmacyEdit($request, $pharmacy);

        return view('pharmacies.edit', compact('pharmacy'));
    }

    public function update(Request $request, Pharmacy $pharmacy)
    {
        $this->authorizePharmacyEdit($request, $pharmacy);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'license_number' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('pharmacy-logos', 'public');
        }

        // Only an admin may deactivate/reactivate a pharmacy.
        if (! $request->user()->isAdmin()) {
            unset($validated['is_active']);
        }

        $pharmacy->update($validated);

        return back()->with('success', 'Pharmacy profile updated.');
    }

    private function authorizePharmacyEdit(Request $request, Pharmacy $pharmacy): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isPharmacist() && $user->pharmacy_id === $pharmacy->id), 403);
    }
}
