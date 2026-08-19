@extends('layouts.app')
@section('content')
@php $user = auth()->user(); @endphp
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">{{ $user->role === 'patient' ? 'My Appointments' : 'Appointments' }}</h1>

<table class="w-full card overflow-hidden">
    <thead class="text-left text-sm">
        <tr>
            <th class="p-3">Date</th>
            <th class="p-3">Time</th>
            <th class="p-3">Doctor</th>
            <th class="p-3">Patient</th>
            <th class="p-3">Status</th>
            <th class="p-3">Paid</th>
            <th class="p-3"></th>
        </tr>
    </thead>
    <tbody>
        @forelse($appointments as $appointment)
        <tr class="border-t">
            <td class="p-3">{{ $appointment->appointment_date->toDateString() }}</td>
            <td class="p-3">{{ $appointment->appointment_time }}</td>
            <td class="p-3">Dr. {{ $appointment->doctor->user->name ?? '-' }}</td>
            <td class="p-3">{{ $appointment->patient->user->name ?? '-' }}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-xs
                    {{ $appointment->status === 'confirmed' ? 'bg-emerald-100 text-emerald-700' :
                       ($appointment->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-[color:var(--color-ink-3)]') }}">
                    {{ ucfirst($appointment->status) }}
                </span>
            </td>
            <td class="p-3">
                @if($appointment->is_paid)
                    <span class="font-semibold text-xs">Paid</span>
                @else
                    <a href="{{ route('payments.checkout', ['type' => 'appointment', 'id' => $appointment->id]) }}" class="text-[#d99a2b] text-xs">Pay now</a>
                @endif
            </td>
            <td class="p-3">
                @if($user->role === 'doctor' || $user->role === 'admin')
                    <form method="POST" action="{{ route('appointments.status', $appointment) }}" class="flex gap-1">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="border rounded text-xs px-1" onchange="this.form.submit()">
                            @foreach(['pending','confirmed','completed','cancelled','no_show'] as $status)
                                <option value="{{ $status }}" {{ $appointment->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="p-3 text-[color:var(--color-muted)]">No appointments found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">{{ $appointments->links() }}</div>
@endsection
