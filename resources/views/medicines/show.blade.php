@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">{{ $medicine->name }}</h1>
    @if(in_array(auth()->user()->role, ['admin', 'pharmacist']))
        <a href="{{ route('medicines.edit', $medicine) }}" class="capsule-btn">Edit</a>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="card p-5 space-y-2">
        <div><span class="text-[color:var(--color-muted)] text-sm">Generic name</span><div>{{ $medicine->generic_name ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Category</span><div>{{ $medicine->category->name ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Supplier</span><div>{{ $medicine->supplier->name ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Manufacturer</span><div>{{ $medicine->manufacturer ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Batch number</span><div>{{ $medicine->batch_number ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Barcode</span><div>{{ $medicine->barcode ?? '-' }}</div></div>
    </div>

    <div class="card p-5 space-y-2">
        <div><span class="text-[color:var(--color-muted)] text-sm">Unit price</span><div>${{ number_format($medicine->unit_price, 2) }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Cost price</span><div>${{ number_format($medicine->cost_price, 2) }}</div></div>
        <div>
            <span class="text-[color:var(--color-muted)] text-sm">Quantity in stock</span>
            <div class="{{ $medicine->isLowStock() ? 'text-[#e14b4b] font-semibold' : '' }}">
                {{ $medicine->quantity }} @if($medicine->isLowStock()) (Low stock — reorder level {{ $medicine->reorder_level }}) @endif
            </div>
        </div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Expiry date</span><div>{{ optional($medicine->expiry_date)->toDateString() ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Prescription required</span><div>{{ $medicine->is_prescription_required ? 'Yes' : 'No' }}</div></div>
    </div>
</div>

@if($medicine->description)
    <div class="card p-5 mt-6">
        <h2 class="font-semibold mb-2">Description</h2>
        <p class="text-[color:var(--color-ink-3)]">{{ $medicine->description }}</p>
    </div>
@endif

@if(in_array(auth()->user()->role, ['admin', 'pharmacist']))
    <div class="card p-5 mt-6">
        <h2 class="font-semibold mb-3">Adjust Stock</h2>
        <form method="POST" action="{{ route('medicines.adjust-stock', $medicine) }}" class="flex flex-wrap gap-2 items-end">
            @csrf
            <div>
                <label class="block text-sm mb-1">Type</label>
                <select name="type" class="field-input">
                    <option value="in">In (restock)</option>
                    <option value="out">Out</option>
                    <option value="adjustment">Adjustment</option>
                    <option value="expired">Expired</option>
                    <option value="damaged">Damaged</option>
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Quantity</label>
                <input type="number" name="quantity" min="1" required class="field-input w-28">
            </div>
            <div>
                <label class="block text-sm mb-1">Reason</label>
                <input type="text" name="reason" class="field-input">
            </div>
            <button class="capsule-btn">Update Stock</button>
        </form>
    </div>

    <div class="card p-5 mt-6">
        <h2 class="font-semibold mb-3">Stock History</h2>
        <table class="w-full text-sm">
            <thead class="text-left text-[color:var(--color-muted)]">
                <tr><th class="py-1">Date</th><th>Type</th><th>Qty</th><th>Before → After</th><th>By</th></tr>
            </thead>
            <tbody>
                @forelse($medicine->stockTransactions as $tx)
                    <tr class="border-t">
                        <td class="py-1">{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ ucfirst($tx->type) }}</td>
                        <td>{{ $tx->quantity }}</td>
                        <td>{{ $tx->quantity_before }} → {{ $tx->quantity_after }}</td>
                        <td>{{ $tx->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-3 text-[color:var(--color-muted)]">No stock movements yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif

<a href="{{ route('medicines.index') }}" class="inline-block mt-6 font-semibold">← Back to inventory</a>
@endsection
