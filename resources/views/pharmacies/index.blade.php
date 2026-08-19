@extends('layouts.app')
@section('title', 'Pharmacies — PharmaCare')
@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<div class="flex flex-wrap justify-between items-center gap-4 mb-7">
    <div>
        <h1 class="font-display text-2xl font-semibold tracking-tight" style="color: var(--color-ink-3);">
            {{ $isAdmin ? 'Pharmacies' : 'Choose a Pharmacy' }}
        </h1>
        <p class="text-sm mt-1" style="color: var(--color-muted);">
            {{ $isAdmin ? $pharmacies->total() . ' pharmacies registered on PharmaCare.' : 'Pick a pharmacy to browse its medicines and place an order.' }}
        </p>
    </div>
    @if($isAdmin)
        <a href="{{ route('pharmacies.create') }}" class="capsule-btn">
            @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4'])
            Register Pharmacy
        </a>
    @endif
</div>

<form method="GET" class="card p-4 mb-6 flex flex-wrap items-center gap-3">
    <div class="flex items-center gap-2 flex-1 min-w-[200px] px-3 py-2 rounded-lg" style="background: var(--color-surface); border: 1.5px solid var(--color-line);">
        @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4 text-[color:var(--color-muted)]'])
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search pharmacies by name..." class="bg-transparent flex-1 text-sm outline-none">
    </div>
    @if($cities->isNotEmpty())
        <select name="city" onchange="this.form.submit()" class="field-input w-auto">
            <option value="">All cities</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
        </select>
    @endif
    <button class="capsule-btn-outline">Filter</button>
</form>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($pharmacies as $pharmacy)
        <a href="{{ route('pharmacies.show', $pharmacy) }}" class="card p-5 flex flex-col hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                @if($pharmacy->logo)
                    <img src="{{ asset('storage/' . $pharmacy->logo) }}" class="w-11 h-11 rounded-full object-cover" alt="{{ $pharmacy->name }}">
                @else
                    <span class="w-11 h-11 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface);">
                        @include('partials.icon', ['name' => 'capsule', 'class' => 'w-5 h-5 text-[color:var(--color-ink)]'])
                    </span>
                @endif
                @if($isAdmin && ! $pharmacy->is_active)
                    <span class="badge-pill badge-red">Inactive</span>
                @endif
            </div>
            <h3 class="font-display font-semibold mb-1" style="color: var(--color-ink-3);">{{ $pharmacy->name }}</h3>
            <p class="text-xs mb-4" style="color: var(--color-muted);">{{ $pharmacy->city ?? 'Location not set' }}</p>
            <p class="text-xs mb-4 line-clamp-2 flex-1" style="color: var(--color-muted);">{{ $pharmacy->description ?? 'No description yet.' }}</p>
            <div class="flex items-center justify-between text-xs pt-4 border-t" style="border-color: var(--color-line); color: var(--color-muted);">
                <span>{{ $pharmacy->medicines_count }} medicines</span>
                <span class="font-medium" style="color: var(--color-ink);">Browse →</span>
            </div>
        </a>
    @empty
        <div class="col-span-full text-center py-16" style="color: var(--color-muted);">No pharmacies match your search.</div>
    @endforelse
</div>

<div class="mt-5">{{ $pharmacies->links() }}</div>
@endsection
