@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="font-display text-2xl font-semibold tracking-tight text-[color:var(--color-ink-3)]">{{ $patient->user->name }}</h1>
    @if(auth()->user()->canMessage($patient->user))
        <form method="POST" action="{{ route('chat.start', $patient->user) }}">
            @csrf
            <button class="capsule-btn-outline text-xs">
                @include('partials.icon', ['name' => 'chat', 'class' => 'w-3.5 h-3.5'])
                Message
            </button>
        </form>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="card p-5 space-y-2">
        <div><span class="text-[color:var(--color-muted)] text-sm">Email</span><div>{{ $patient->user->email }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Date of birth</span><div>{{ optional($patient->date_of_birth)->toDateString() ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Gender</span><div>{{ ucfirst($patient->gender ?? '-') }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Blood group</span><div>{{ $patient->blood_group ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Emergency contact</span><div>{{ $patient->emergency_contact ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Address</span><div>{{ $patient->address ?? '-' }}</div></div>
    </div>

    <div class="card p-5 space-y-2">
        <div><span class="text-[color:var(--color-muted)] text-sm">Allergies</span><div>{{ $patient->allergies ?? '-' }}</div></div>
        <div><span class="text-[color:var(--color-muted)] text-sm">Medical history</span><div>{{ $patient->medical_history ?? '-' }}</div></div>
    </div>
</div>

<div class="card p-5 mt-6">
    <h2 class="font-semibold mb-3">Appointments</h2>
    <table class="w-full text-sm">
        <thead class="text-left text-[color:var(--color-muted)]">
            <tr><th class="py-1">Date</th><th>Time</th><th>Doctor</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($patient->appointments as $appointment)
                <tr class="border-t">
                    <td class="py-1">{{ $appointment->appointment_date->toDateString() }}</td>
                    <td>{{ $appointment->appointment_time }}</td>
                    <td>Dr. {{ $appointment->doctor->user->name ?? '-' }}</td>
                    <td>{{ ucfirst($appointment->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-3 text-[color:var(--color-muted)]">No appointments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(auth()->id() === $patient->user_id || auth()->user()->role === 'admin')
    <div class="card p-5 mt-6">
        <h2 class="font-semibold mb-3">Update Profile</h2>
        <form method="POST" action="{{ route('patients.update', $patient) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm mb-1">Date of birth</label>
                <input type="date" name="date_of_birth" value="{{ optional($patient->date_of_birth)->toDateString() }}" class="w-full field-input">
            </div>
            <div>
                <label class="block text-sm mb-1">Gender</label>
                <select name="gender" class="w-full field-input">
                    <option value="">-</option>
                    <option value="male" {{ $patient->gender === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ $patient->gender === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ $patient->gender === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Blood group</label>
                <input type="text" name="blood_group" value="{{ $patient->blood_group }}" class="w-full field-input">
            </div>
            <div>
                <label class="block text-sm mb-1">Emergency contact</label>
                <input type="text" name="emergency_contact" value="{{ $patient->emergency_contact }}" class="w-full field-input">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Address</label>
                <textarea name="address" rows="2" class="w-full field-input">{{ $patient->address }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Allergies</label>
                <textarea name="allergies" rows="2" class="w-full field-input">{{ $patient->allergies }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Medical history</label>
                <textarea name="medical_history" rows="2" class="w-full field-input">{{ $patient->medical_history }}</textarea>
            </div>
            <div class="md:col-span-2">
                <button class="capsule-btn">Save Changes</button>
            </div>
        </form>
    </div>
@endif
@endsection
