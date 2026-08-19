@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-2 text-[color:var(--color-ink-3)]">Book Appointment</h1>
<p class="text-[color:var(--color-muted)] mb-6">Dr. {{ $doctor->user->name }} — {{ $doctor->specialization }} — ${{ number_format($doctor->consultation_fee, 2) }}</p>

@if($bookedSlots->isNotEmpty())
    <div class="bg-[#fbf1de] text-[#8a6215] text-sm rounded p-3 mb-4">
        Already booked: 
        @foreach($bookedSlots as $slot)
            {{ $slot->appointment_date->toDateString() }} {{ $slot->appointment_time }}@if(!$loop->last), @endif
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('appointments.store') }}" class="card p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

    <div>
        <label class="block text-sm mb-1">Date</label>
        <input type="date" name="appointment_date" min="{{ now()->toDateString() }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Time</label>
        <input type="time" name="appointment_time" required class="w-full field-input">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Reason for visit</label>
        <textarea name="reason" rows="3" required class="w-full field-input"></textarea>
    </div>

    <div class="md:col-span-2">
        <button class="capsule-btn">Book & Continue to Payment</button>
        <a href="{{ route('doctors.show', $doctor) }}" class="ml-3 text-gray-600">Cancel</a>
    </div>
</form>
@endsection
