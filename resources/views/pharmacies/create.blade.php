@extends('layouts.app')
@section('title', 'Register Pharmacy — PharmaCare')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6" style="color: var(--color-ink-3);">Register a Pharmacy</h1>

<form method="POST" action="{{ route('pharmacies.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="card p-6 grid sm:grid-cols-2 gap-4">
        <h2 class="sm:col-span-2 font-display font-semibold mb-1" style="color: var(--color-ink-3);">Pharmacy details</h2>

        <div class="sm:col-span-2">
            <label class="field-label">Pharmacy name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="field-input">
        </div>
        <div>
            <label class="field-label">City</label>
            <input type="text" name="city" value="{{ old('city') }}" class="field-input">
        </div>
        <div>
            <label class="field-label">License number</label>
            <input type="text" name="license_number" value="{{ old('license_number') }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Address</label>
            <input type="text" name="address" value="{{ old('address') }}" class="field-input">
        </div>
        <div>
            <label class="field-label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="field-input">
        </div>
        <div>
            <label class="field-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Description</label>
            <textarea name="description" rows="3" class="field-input">{{ old('description') }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Logo</label>
            <input type="file" name="logo" accept="image/*" class="field-input">
        </div>
    </div>

    <div class="card p-6 grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <h2 class="font-display font-semibold mb-1" style="color: var(--color-ink-3);">First pharmacist account</h2>
            <p class="text-sm" style="color: var(--color-muted);">Optional — create the account this pharmacy will log in with. You can also add one later.</p>
        </div>
        <div>
            <label class="field-label">Name</label>
            <input type="text" name="pharmacist_name" value="{{ old('pharmacist_name') }}" class="field-input">
        </div>
        <div>
            <label class="field-label">Email</label>
            <input type="email" name="pharmacist_email" value="{{ old('pharmacist_email') }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Password</label>
            <input type="password" name="pharmacist_password" minlength="10" class="field-input">
        </div>
    </div>

    <div>
        <button class="capsule-btn">Register Pharmacy</button>
        <a href="{{ route('pharmacies.index') }}" class="ml-3 text-sm font-medium" style="color: var(--color-muted);">Cancel</a>
    </div>
</form>
@endsection
