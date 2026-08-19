@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">Doctors</h1>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('doctors.create') }}" class="capsule-btn">+ Add Doctor</a>
    @endif
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="specialization" value="{{ request('specialization') }}" placeholder="Filter by specialization..." class="field-input flex-1">
    <button class="capsule-btn-outline">Filter</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @forelse($doctors as $doctor)
        <a href="{{ route('doctors.show', $doctor) }}" class="card p-5 hover:shadow-md">
            <div class="font-semibold">Dr. {{ $doctor->user->name }}</div>
            <div class="text-sm text-[color:var(--color-muted)]">{{ $doctor->specialization }}</div>
            <div class="text-sm mt-2">${{ number_format($doctor->consultation_fee, 2) }} / consultation</div>
        </a>
    @empty
        <p class="text-[color:var(--color-muted)]">No verified doctors found.</p>
    @endforelse
</div>

<div class="mt-4">{{ $doctors->links() }}</div>
@endsection
