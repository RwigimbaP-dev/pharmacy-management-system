@extends('layouts.app')
@section('title', $pharmacy->name . ' — PharmaCare')
@section('content')
@php
    $user = auth()->user();
    $canEdit = $user->isAdmin() || ($user->isPharmacist() && $user->pharmacy_id === $pharmacy->id);
    $contactPharmacist = $pharmacy->pharmacists()->first();
@endphp

<a href="{{ route('pharmacies.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium mb-4" style="color: var(--color-muted);">
    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-3.5 h-3.5 rotate-180'])
    All pharmacies
</a>

<div class="card p-6 mb-7">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex items-center gap-4">
            @if($pharmacy->logo)
                <img src="{{ asset('storage/' . $pharmacy->logo) }}" class="w-16 h-16 rounded-full object-cover" alt="{{ $pharmacy->name }}">
            @else
                <span class="w-16 h-16 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-7 h-7 text-[color:var(--color-ink)]'])
                </span>
            @endif
            <div>
                <h1 class="font-display text-2xl font-semibold tracking-tight" style="color: var(--color-ink-3);">{{ $pharmacy->name }}</h1>
                <p class="text-sm" style="color: var(--color-muted);">{{ $pharmacy->city ?? 'Location not set' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if(! $pharmacy->is_active)
                <span class="badge-pill badge-red">Inactive</span>
            @endif
            @if($canEdit)
                <a href="{{ route('pharmacies.edit', $pharmacy) }}" class="capsule-btn-outline text-xs">Edit profile</a>
            @endif
            @if($user->isPatient())
                <a href="{{ route('cart.index') }}" class="capsule-btn-outline text-xs">
                    @include('partials.icon', ['name' => 'bag', 'class' => 'w-3.5 h-3.5'])
                    View Cart
                </a>
            @endif
            @if($contactPharmacist && $user->canMessage($contactPharmacist))
                <form method="POST" action="{{ route('chat.start', $contactPharmacist) }}">
                    @csrf
                    <button class="capsule-btn-outline text-xs">
                        @include('partials.icon', ['name' => 'chat', 'class' => 'w-3.5 h-3.5'])
                        Message Pharmacy
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($pharmacy->description)
        <p class="text-sm mt-4" style="color: var(--color-ink-3);">{{ $pharmacy->description }}</p>
    @endif

    <div class="grid sm:grid-cols-3 gap-4 mt-5 pt-5 border-t text-sm" style="border-color: var(--color-line);">
        <div><span class="text-xs" style="color: var(--color-muted);">Address</span><div style="color: var(--color-ink-3);">{{ $pharmacy->address ?? '-' }}</div></div>
        <div><span class="text-xs" style="color: var(--color-muted);">Phone</span><div style="color: var(--color-ink-3);">{{ $pharmacy->phone ?? '-' }}</div></div>
        <div><span class="text-xs" style="color: var(--color-muted);">Email</span><div style="color: var(--color-ink-3);">{{ $pharmacy->email ?? '-' }}</div></div>
    </div>
</div>

<div class="flex items-center justify-between mb-5">
    <h2 class="font-display text-lg font-semibold" style="color: var(--color-ink-3);">Medicines</h2>
</div>

<form method="GET" class="card p-4 mb-6 flex items-center gap-3">
    <div class="flex items-center gap-2 flex-1 min-w-[200px] px-3 py-2 rounded-lg" style="background: var(--color-surface); border: 1.5px solid var(--color-line);">
        @include('partials.icon', ['name' => 'search', 'class' => 'w-4 h-4 text-[color:var(--color-muted)]'])
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search this pharmacy's medicines..." class="bg-transparent flex-1 text-sm outline-none">
    </div>
    <button class="capsule-btn-outline">Search</button>
</form>

@include('medicines._shopping-grid')
@endsection
