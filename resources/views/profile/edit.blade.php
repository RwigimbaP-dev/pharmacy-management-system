@extends('layouts.app')
@section('title', 'Your Profile — PharmaCare')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-1" style="color: var(--color-ink-3);">Your Profile</h1>
<p class="text-sm mb-7" style="color: var(--color-muted);">Manage your account details and security.</p>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">

        {{-- Basic info --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-5" style="color: var(--color-ink-3);">Basic information</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-4">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" class="w-16 h-16 rounded-full object-cover" alt="{{ $user->name }}">
                    @else
                        <div class="w-16 h-16 rounded-full flex items-center justify-center font-display font-semibold text-xl"
                             style="background: var(--color-surface); color: var(--color-ink);">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <label class="capsule-btn-outline text-xs cursor-pointer inline-block">
                            Change photo
                            <input type="file" name="avatar" accept="image/*" class="hidden" onchange="this.form.querySelector('#avatar-name').textContent = this.files[0]?.name ?? ''; this.closest('form').submit()">
                        </label>
                        <p id="avatar-name" class="text-xs mt-1.5" style="color: var(--color-muted);">JPG or PNG, up to 2MB</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label">Full name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="field-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="field-input">
                    </div>
                </div>

                <button class="capsule-btn">Save changes</button>
            </form>
        </div>

        {{-- Password --}}
        <div class="card p-6">
            <h2 class="font-display font-semibold mb-1" style="color: var(--color-ink-3);">Password</h2>
            <p class="text-sm mb-5" style="color: var(--color-muted);">Use at least 10 characters.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="field-label">Current password</label>
                    <input type="password" name="current_password" required class="field-input">
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label">New password</label>
                        <input type="password" name="password" minlength="10" required class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Confirm new password</label>
                        <input type="password" name="password_confirmation" required class="field-input">
                    </div>
                </div>
                <button class="capsule-btn-outline">Update password</button>
            </form>
        </div>
    </div>

    {{-- Role-specific side panel --}}
    <div class="space-y-6">
        <div class="card p-6" style="background: linear-gradient(165deg, var(--color-ink) 0%, var(--color-ink-2) 100%); border: none;">
            <span class="badge-pill mb-4" style="background: rgba(0,211,127,0.16); color: var(--color-mint);">
                @include('partials.icon', ['name' => 'pulse', 'class' => 'w-3.5 h-3.5'])
                {{ ucfirst($user->role) }} account
            </span>

            @if($user->isPatient() && $user->patient)
                <h3 class="font-display text-lg font-semibold text-white mb-2">Medical information</h3>
                <p class="text-sm text-white/60 leading-relaxed mb-5">
                    Blood group, allergies, medical history and emergency contact — kept on file for doctors treating you.
                </p>
                <a href="{{ route('patients.show', $user->patient) }}" class="capsule-btn w-full justify-center">
                    Edit medical info
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </a>
            @elseif($user->isDoctor() && $user->doctor)
                <h3 class="font-display text-lg font-semibold text-white mb-2">Professional profile</h3>
                <p class="text-sm text-white/60 leading-relaxed mb-5">
                    Specialization, consultation fee, bio and availability — this is what patients see.
                </p>
                <a href="{{ route('doctors.show', $user->doctor) }}" class="capsule-btn w-full justify-center">
                    Edit professional profile
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </a>
            @elseif($user->isPharmacist() && $user->pharmacy)
                <h3 class="font-display text-lg font-semibold text-white mb-2">Your pharmacy</h3>
                <p class="text-sm text-white/60 leading-relaxed mb-5">
                    {{ $user->pharmacy->name }} — manage its profile, inventory and incoming orders.
                </p>
                <a href="{{ route('pharmacies.show', $user->pharmacy) }}" class="capsule-btn w-full justify-center">
                    Manage my pharmacy
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'w-4 h-4'])
                </a>
            @elseif($user->isPharmacist())
                <h3 class="font-display text-lg font-semibold text-white mb-2">No pharmacy linked</h3>
                <p class="text-sm text-white/60 leading-relaxed">
                    Your account isn't linked to a pharmacy yet — ask an admin to assign you to one.
                </p>
            @else
                <h3 class="font-display text-lg font-semibold text-white mb-2">{{ ucfirst($user->role) }} access</h3>
                <p class="text-sm text-white/60 leading-relaxed">
                    Your account details here apply platform-wide. Contact another admin if you need your role changed.
                </p>
            @endif
        </div>

        <div class="card p-6">
            <h3 class="font-display font-semibold mb-4 text-sm" style="color: var(--color-ink-3);">Account</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt style="color: var(--color-muted);">Member since</dt>
                    <dd class="data-mono" style="color: var(--color-ink-3);">{{ $user->created_at->format('M j, Y') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt style="color: var(--color-muted);">Last login</dt>
                    <dd class="data-mono" style="color: var(--color-ink-3);">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
