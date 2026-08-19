@extends('layouts.app')
@section('title', 'Medicine Inventory — PharmaCare')
@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<div class="flex flex-wrap justify-between items-center gap-4 mb-7">
    <div>
        <h1 class="font-display text-2xl font-semibold tracking-tight" style="color: var(--color-ink-3);">Medicine Inventory</h1>
        <p class="text-sm mt-1" style="color: var(--color-muted);">
            {{ $medicines->total() }} medicines {{ $isAdmin ? 'across all pharmacies' : 'on record' }}
        </p>
    </div>
    <a href="{{ route('medicines.create') }}" class="capsule-btn">
        @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4'])
        Add Medicine
    </a>
</div>

<form method="GET" class="card p-4 mb-6 flex flex-wrap items-center gap-3">
    <div class="flex items-center gap-2 flex-1 min-w-[200px] px-3 py-2 rounded-lg" style="background: var(--color-surface); border: 1.5px solid var(--color-line);">
        @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4 text-[color:var(--color-muted)]'])
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search medicines by name..." class="bg-transparent flex-1 text-sm outline-none">
    </div>
    @if($isAdmin)
        <select name="pharmacy_id" onchange="this.form.submit()" class="field-input w-auto">
            <option value="">All pharmacies</option>
            @foreach($pharmacies as $pharmacy)
                <option value="{{ $pharmacy->id }}" {{ (string) request('pharmacy_id') === (string) $pharmacy->id ? 'selected' : '' }}>{{ $pharmacy->name }}</option>
            @endforeach
        </select>
    @endif
    <label class="flex items-center gap-2 text-sm font-medium" style="color: var(--color-muted);">
        <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()" style="accent-color: var(--color-mint);"> Low stock
    </label>
    <label class="flex items-center gap-2 text-sm font-medium" style="color: var(--color-muted);">
        <input type="checkbox" name="expiring" value="1" {{ request('expiring') ? 'checked' : '' }} onchange="this.form.submit()" style="accent-color: var(--color-mint);"> Expiring soon
    </label>
    <button class="capsule-btn-outline">Filter</button>
</form>

<div class="card overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left" style="background: var(--color-surface); color: var(--color-muted);">
                <th class="px-5 py-3 font-medium">Name</th>
                @if($isAdmin)<th class="px-5 py-3 font-medium">Pharmacy</th>@endif
                <th class="px-5 py-3 font-medium">Category</th>
                <th class="px-5 py-3 font-medium">Price</th>
                <th class="px-5 py-3 font-medium">Quantity</th>
                <th class="px-5 py-3 font-medium">Expiry</th>
                <th class="px-5 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicines as $medicine)
            <tr class="border-t" style="border-color: var(--color-line);">
                <td class="px-5 py-3.5 font-medium" style="color: var(--color-ink-3);">{{ $medicine->name }}</td>
                @if($isAdmin)<td class="px-5 py-3.5" style="color: var(--color-muted);">{{ $medicine->pharmacy->name ?? '-' }}</td>@endif
                <td class="px-5 py-3.5" style="color: var(--color-muted);">{{ $medicine->category->name ?? '-' }}</td>
                <td class="px-5 py-3.5 data-mono" style="color: var(--color-ink-3);">${{ number_format($medicine->unit_price, 2) }}</td>
                <td class="px-5 py-3.5">
                    <span class="data-mono" style="color: var(--color-ink-3);">{{ $medicine->quantity }}</span>
                    @if($medicine->isLowStock())
                        <span class="badge-pill badge-amber ml-2">Low</span>
                    @endif
                </td>
                <td class="px-5 py-3.5 data-mono" style="color: var(--color-muted);">{{ optional($medicine->expiry_date)->toDateString() ?? '-' }}</td>
                <td class="px-5 py-3.5 text-right">
                    <a href="{{ route('medicines.show', $medicine) }}" class="capsule-btn-outline py-1.5 px-4 text-xs">View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="{{ $isAdmin ? 7 : 6 }}" class="px-5 py-10 text-center" style="color: var(--color-muted);">No medicines match your filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $medicines->links() }}</div>
@endsection
