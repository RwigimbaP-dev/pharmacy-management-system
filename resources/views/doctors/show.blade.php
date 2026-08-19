@extends('layouts.app')
@section('content')
@php
    $me = auth()->user();
    $canEdit = $me && ($me->isAdmin() || ($me->isDoctor() && $me->doctor?->id === $doctor->id));
@endphp

<div class="card p-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">Dr. {{ $doctor->user->name }}</h1>
            <p class="text-[color:var(--color-muted)]">{{ $doctor->specialization }}</p>
        </div>
        <span class="badge-pill {{ $doctor->is_verified ? 'badge-mint' : 'badge-amber' }}">
            {{ $doctor->is_verified ? 'Verified' : 'Pending verification' }}
        </span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 text-sm">
        <div><span class="text-[color:var(--color-muted)]">License</span><div>{{ $doctor->license_number }}</div></div>
        <div><span class="text-[color:var(--color-muted)]">Fee</span><div class="data-mono">${{ number_format($doctor->consultation_fee, 2) }}</div></div>
        <div><span class="text-[color:var(--color-muted)]">Hours</span><div>{{ $doctor->start_time }} – {{ $doctor->end_time }}</div></div>
        <div><span class="text-[color:var(--color-muted)]">Available</span><div>{{ implode(', ', $doctor->available_days ?? []) ?: '-' }}</div></div>
    </div>

    @if($doctor->bio)
        <p class="mt-6 text-[color:var(--color-ink-3)]">{{ $doctor->bio }}</p>
    @endif

    <div class="mt-6 flex gap-3">
        @auth
            @if($me->role === 'patient')
                <a href="{{ route('appointments.create', $doctor) }}" class="capsule-btn">Book Appointment</a>
            @endif
            @if($me->canMessage($doctor->user))
                <form method="POST" action="{{ route('chat.start', $doctor->user) }}">
                    @csrf
                    <button class="capsule-btn-outline">Message Doctor</button>
                </form>
            @endif
            @if($me->isAdmin())
                <form method="POST" action="{{ route('doctors.update', $doctor) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_verified" value="{{ $doctor->is_verified ? 0 : 1 }}">
                    <button class="capsule-btn-outline">
                        {{ $doctor->is_verified ? 'Unverify' : 'Verify' }} Doctor
                    </button>
                </form>
            @endif
        @endauth
    </div>
</div>

@if($canEdit)
    <div class="card p-6 mt-6">
        <h2 class="font-display font-semibold mb-1 text-[color:var(--color-ink-3)]">Edit professional profile</h2>
        <p class="text-sm mb-5 text-[color:var(--color-muted)]">This is what patients see when they search for a doctor.</p>

        <form method="POST" action="{{ route('doctors.update', $doctor) }}" class="grid sm:grid-cols-2 gap-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="field-label">Specialization</label>
                <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" class="field-input">
            </div>
            <div>
                <label class="field-label">Consultation fee</label>
                <input type="number" step="0.01" min="0" name="consultation_fee" value="{{ old('consultation_fee', $doctor->consultation_fee) }}" class="field-input">
            </div>

            <div>
                <label class="field-label">Start time</label>
                <input type="time" name="start_time" value="{{ old('start_time', $doctor->start_time) }}" class="field-input">
            </div>
            <div>
                <label class="field-label">End time</label>
                <input type="time" name="end_time" value="{{ old('end_time', $doctor->end_time) }}" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label class="field-label">Available days</label>
                <div class="flex flex-wrap gap-3">
                    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                        <label class="flex items-center gap-1.5 text-sm text-[color:var(--color-muted)]">
                            <input type="checkbox" name="available_days[]" value="{{ $day }}"
                                {{ in_array($day, old('available_days', $doctor->available_days ?? [])) ? 'checked' : '' }}
                                style="accent-color: var(--color-mint);">
                            {{ $day }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="field-label">Bio</label>
                <textarea name="bio" rows="4" class="field-input">{{ old('bio', $doctor->bio) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <button class="capsule-btn">Save changes</button>
            </div>
        </form>
    </div>
@endif

<a href="{{ route('doctors.index') }}" class="inline-block mt-6 font-semibold text-[color:var(--color-ink)]">← Back to doctors</a>
@endsection
