@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">Add Doctor</h1>

<form method="POST" action="{{ route('doctors.store') }}" class="card p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf

    <div>
        <label class="block text-sm mb-1">Full name</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" minlength="10" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Confirm password</label>
        <input type="password" name="password_confirmation" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Specialization</label>
        <input type="text" name="specialization" value="{{ old('specialization') }}" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">License number</label>
        <input type="text" name="license_number" value="{{ old('license_number') }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Consultation fee</label>
        <input type="number" step="0.01" min="0" name="consultation_fee" value="{{ old('consultation_fee') }}" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Start time</label>
        <input type="time" name="start_time" value="{{ old('start_time', '09:00') }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">End time</label>
        <input type="time" name="end_time" value="{{ old('end_time', '17:00') }}" class="w-full field-input">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Available days</label>
        <div class="flex flex-wrap gap-3">
            @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                <label class="flex items-center gap-1 text-sm">
                    <input type="checkbox" name="available_days[]" value="{{ $day }}"
                        {{ in_array($day, old('available_days', [])) ? 'checked' : '' }}>
                    {{ $day }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Bio</label>
        <textarea name="bio" rows="3" class="w-full field-input">{{ old('bio') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <button class="capsule-btn">Save Doctor</button>
        <a href="{{ route('doctors.index') }}" class="ml-3 text-gray-600">Cancel</a>
    </div>
</form>
@endsection
