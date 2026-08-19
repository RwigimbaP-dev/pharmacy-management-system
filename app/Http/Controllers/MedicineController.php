<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicineRequest;
use App\Models\Medicine;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $medicines = Medicine::query()
            ->with(['category', 'supplier', 'pharmacy'])
            ->when($user->isPharmacist(), fn ($q) => $q->where('pharmacy_id', $user->pharmacy_id))
            ->when($user->isAdmin() && $request->pharmacy_id, fn ($q) => $q->where('pharmacy_id', $request->pharmacy_id))
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->low_stock, fn ($q) => $q->lowStock())
            ->when($request->expiring, fn ($q) => $q->expiringSoon())
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $pharmacies = $user->isAdmin() ? \App\Models\Pharmacy::orderBy('name')->get() : collect();

        return view('medicines.index', compact('medicines', 'pharmacies'));
    }

    public function create()
    {
        $pharmacies = auth()->user()->isAdmin() ? \App\Models\Pharmacy::orderBy('name')->get() : collect();

        return view('medicines.create', compact('pharmacies'));
    }

    public function store(StoreMedicineRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        // Pharmacists can only stock their own pharmacy; admins must pick one.
        if ($user->isPharmacist()) {
            abort_unless($user->pharmacy_id, 422, 'Your account is not linked to a pharmacy yet — contact an admin.');
            $data['pharmacy_id'] = $user->pharmacy_id;
        } else {
            $request->validate(['pharmacy_id' => 'required|exists:pharmacies,id']);
            $data['pharmacy_id'] = $request->pharmacy_id;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $medicine = Medicine::create($data);

        if ($medicine->quantity > 0) {
            StockTransaction::create([
                'medicine_id' => $medicine->id,
                'user_id' => $request->user()->id,
                'type' => 'in',
                'quantity' => $medicine->quantity,
                'quantity_before' => 0,
                'quantity_after' => $medicine->quantity,
                'reason' => 'Initial stock',
            ]);
        }

        return redirect()->route('medicines.index')->with('success', 'Medicine added to inventory.');
    }

    public function show(Medicine $medicine)
    {
        $medicine->load(['category', 'supplier', 'pharmacy', 'stockTransactions.user']);
        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine)
    {
        $this->authorizeOwnPharmacy($medicine);

        return view('medicines.edit', compact('medicine'));
    }

    public function update(StoreMedicineRequest $request, Medicine $medicine)
    {
        $this->authorizeOwnPharmacy($medicine);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($medicine->image) {
                Storage::disk('public')->delete($medicine->image);
            }
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $medicine->update($data);

        return redirect()->route('medicines.index')->with('success', 'Medicine updated.');
    }

    public function destroy(Medicine $medicine)
    {
        $this->authorizeOwnPharmacy($medicine);

        $medicine->delete(); // soft delete
        return redirect()->route('medicines.index')->with('success', 'Medicine removed.');
    }

    /**
     * Adjust stock levels (restock, damage, expiry write-off) with a full audit trail.
     */
    public function adjustStock(Request $request, Medicine $medicine)
    {
        $this->authorizeOwnPharmacy($medicine);

        $validated = $request->validate([
            'type' => 'required|in:in,out,adjustment,expired,damaged',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $medicine, $request) {
            $before = $medicine->quantity;
            $after = in_array($validated['type'], ['in']) ? $before + $validated['quantity'] : $before - $validated['quantity'];
            $after = max(0, $after);

            $medicine->update(['quantity' => $after]);

            StockTransaction::create([
                'medicine_id' => $medicine->id,
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reason' => $validated['reason'] ?? null,
                'reference_no' => 'ADJ-' . strtoupper(uniqid()),
            ]);
        });

        return back()->with('success', 'Stock updated.');
    }

    /**
     * A pharmacist may only manage medicines belonging to their own pharmacy.
     * Admins are unrestricted.
     */
    private function authorizeOwnPharmacy(Medicine $medicine): void
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $medicine->pharmacy_id === $user->pharmacy_id, 403);
    }
}
