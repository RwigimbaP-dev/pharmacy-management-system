@extends('layouts.app')
@section('title', 'Dashboard — PharmaCare')
@section('content')
@php
    $user = auth()->user();
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
@endphp

<div class="mb-8">
    <div class="text-sm font-medium mb-1" style="color: var(--color-mint-dim);">{{ $greeting }}</div>
    <h1 class="font-display text-3xl font-semibold tracking-tight" style="color: var(--color-ink-3);">
        {{ $user->name }}
    </h1>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @if(in_array($user->role, ['admin','pharmacist']))
        <a href="{{ route('medicines.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['medicines'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Medicines in inventory</div>
        </a>

        <a href="{{ route('medicines.index', ['low_stock' => 1]) }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: #fbf1de;">
                    @include('partials.icon', ['name' => 'chart', 'class' => 'w-4.5 h-4.5 text-[#8a6215]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: {{ ($stats['low_stock'] ?? 0) > 0 ? '#8a6215' : 'var(--color-ink-3)' }}">{{ $stats['low_stock'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Low stock items</div>
        </a>

        <div class="card p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: #fbe6e6;">
                    @include('partials.icon', ['name' => 'calendar', 'class' => 'w-4.5 h-4.5 text-[#a72d2d]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['expiring_soon'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Expiring within 30 days</div>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: #e3fbf1;">
                    @include('partials.icon', ['name' => 'bag', 'class' => 'w-4.5 h-4.5 text-[#007a49]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['pending_orders'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Orders to fulfil</div>
        </div>
    @endif

    @if($user->role === 'admin')
        <a href="{{ route('doctors.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'doctor', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['doctors'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Verified doctors</div>
        </a>

        <a href="{{ route('patients.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'users', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['patients'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Registered patients</div>
        </a>

        <a href="{{ route('pharmacies.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['pharmacies'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Registered pharmacies</div>
        </a>
    @endif

    @if(in_array($user->role, ['admin','pharmacist','doctor']))
        <div class="card p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: #e3fbf1;">
                    @include('partials.icon', ['name' => 'calendar', 'class' => 'w-4.5 h-4.5 text-[#007a49]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['appointments_today'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Appointments today</div>
        </div>
    @endif

    @if($user->role === 'patient')
        <a href="{{ route('appointments.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'calendar', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['upcoming_appointments'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Upcoming appointments</div>
        </a>

        <a href="{{ route('orders.index') }}" class="card p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'bag', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
                </span>
            </div>
            <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['active_orders'] ?? 0 }}</div>
            <div class="text-xs mt-1" style="color: var(--color-muted);">Orders placed</div>
        </a>
    @endif

    <a href="{{ route('chat.index') }}" class="card p-5 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="w-9 h-9 rounded-full flex items-center justify-center" style="background: var(--color-surface);">
                @include('partials.icon', ['name' => 'chat', 'class' => 'w-4.5 h-4.5 text-[color:var(--color-ink)]'])
            </span>
            @if(($stats['unread_messages'] ?? 0) > 0)
                <span class="badge-pill badge-mint">New</span>
            @endif
        </div>
        <div class="text-2xl font-display font-semibold data-mono" style="color: var(--color-ink-3);">{{ $stats['unread_messages'] ?? 0 }}</div>
        <div class="text-xs mt-1" style="color: var(--color-muted);">Unread messages</div>
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Upcoming / agenda --}}
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-lg" style="color: var(--color-ink-3);">
                {{ in_array($user->role, ['doctor','patient']) ? 'Upcoming appointments' : 'Quick actions' }}
            </h2>
        </div>

        @if(in_array($user->role, ['doctor','patient']))
            @forelse($recentAppointments as $appointment)
                <div class="flex items-center gap-4 py-3.5 {{ !$loop->last ? 'border-b' : '' }}" style="border-color: var(--color-line);">
                    <div class="w-11 h-11 rounded-xl flex flex-col items-center justify-center shrink-0" style="background: var(--color-surface);">
                        <span class="text-[10px] font-semibold uppercase" style="color: var(--color-mint-dim);">{{ $appointment->appointment_date->format('M') }}</span>
                        <span class="text-sm font-display font-semibold" style="color: var(--color-ink-3);">{{ $appointment->appointment_date->format('d') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium truncate" style="color: var(--color-ink-3);">
                            {{ $user->role === 'doctor' ? ($appointment->patient->user->name ?? 'Patient') : 'Dr. '.($appointment->doctor->user->name ?? '') }}
                        </div>
                        <div class="text-xs" style="color: var(--color-muted);">{{ $appointment->appointment_time }} · {{ ucfirst($appointment->reason ?? 'Consultation') }}</div>
                    </div>
                    <span class="badge-pill {{ $appointment->status === 'confirmed' ? 'badge-mint' : 'badge-ink' }}">{{ ucfirst($appointment->status) }}</span>
                </div>
            @empty
                <div class="text-center py-10">
                    <p class="text-sm mb-4" style="color: var(--color-muted);">Nothing on the calendar yet.</p>
                    @if($user->role === 'patient')
                        <a href="{{ route('doctors.index') }}" class="capsule-btn">Find a doctor</a>
                    @endif
                </div>
            @endforelse
        @else
            <div class="grid sm:grid-cols-2 gap-3">
                @if(in_array($user->role, ['admin','pharmacist']))
                    <a href="{{ route('medicines.create') }}" class="capsule-btn-outline justify-start">
                        @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4'])
                        Add a medicine
                    </a>
                    <a href="{{ route('reports.dashboard') }}" class="capsule-btn-outline justify-start">
                        @include('partials.icon', ['name' => 'chart', 'class' => 'w-4 h-4'])
                        View reports
                    </a>
                @endif
                @if($user->role === 'admin')
                    <a href="{{ route('pharmacies.create') }}" class="capsule-btn-outline justify-start">
                        @include('partials.icon', ['name' => 'capsule', 'class' => 'w-4 h-4'])
                        Register a pharmacy
                    </a>
                    <a href="{{ route('doctors.create') }}" class="capsule-btn-outline justify-start">
                        @include('partials.icon', ['name' => 'doctor', 'class' => 'w-4 h-4'])
                        Add a doctor
                    </a>
                    <a href="{{ route('patients.index') }}" class="capsule-btn-outline justify-start">
                        @include('partials.icon', ['name' => 'users', 'class' => 'w-4 h-4'])
                        View patients
                    </a>
                @endif
                <a href="{{ route('appointments.index') }}" class="capsule-btn-outline justify-start">
                    @include('partials.icon', ['name' => 'calendar', 'class' => 'w-4 h-4'])
                    View appointments
                </a>
                <a href="{{ route('chat.index') }}" class="capsule-btn-outline justify-start">
                    @include('partials.icon', ['name' => 'chat', 'class' => 'w-4 h-4'])
                    Open messages
                </a>
            </div>
        @endif
    </div>

    {{-- Side panel --}}
    <div class="card p-6" style="background: linear-gradient(165deg, var(--color-ink) 0%, var(--color-ink-2) 100%); border: none;">
        <span class="badge-pill mb-5" style="background: rgba(0,211,127,0.16); color: var(--color-mint);">
            @include('partials.icon', ['name' => 'pulse', 'class' => 'w-3.5 h-3.5'])
            {{ ucfirst($user->role) }} account
        </span>
        <h3 class="font-display text-lg font-semibold text-white mb-2">
            @if($user->role === 'patient')
                Need to see a doctor?
            @elseif($user->role === 'doctor')
                Your patients are waiting.
            @else
                Keep the shelves stocked.
            @endif
        </h3>
        <p class="text-sm text-white/60 leading-relaxed mb-6">
            @if($user->role === 'patient')
                Browse verified doctors by specialization and book a slot that works for you — payment happens right after.
            @elseif($user->role === 'doctor')
                Check in on messages and confirm today's bookings before your first appointment.
            @else
                Review items below reorder level so you never turn away a prescription.
            @endif
        </p>
        <a href="{{ $user->role === 'patient' ? route('doctors.index') : ($user->role === 'doctor' ? route('chat.index') : route('medicines.index')) }}"
           class="capsule-btn w-full justify-center">
            {{ $user->role === 'patient' ? 'Find a doctor' : ($user->role === 'doctor' ? 'Open messages' : 'Review inventory') }}
            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
        </a>
    </div>
</div>
@endsection
