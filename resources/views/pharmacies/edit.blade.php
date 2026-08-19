@extends('layouts.app')
@section('title', 'Edit ' . $pharmacy->name . ' — PharmaCare')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6" style="color: var(--color-ink-3);">Edit Pharmacy Profile</h1>

<form method="POST" action="{{ route('pharmacies.update', $pharmacy) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PATCH')

    <div class="card p-6 grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2 flex items-center gap-4 mb-2">
            @if($pharmacy->logo)
                <img src="{{ asset('storage/' . $pharmacy->logo) }}" class="w-14 h-14 rounded-full object-cover" alt="{{ $pharmacy->name }}">
            @else
                <span class="w-14 h-14 rounded-full flex items-center justify-center shrink-0" style="background: var(--color-surface);">
                    @include('partials.icon', ['name' => 'capsule', 'class' => 'w-6 h-6 text-[color:var(--color-ink)]'])
                </span>
            @endif
            <div>
                <label class="capsule-btn-outline text-xs cursor-pointer inline-block">
                    Change logo
                    <input type="file" name="logo" accept="image/*" class="hidden">
                </label>
            </div>
        </div>

        <div class="sm:col-span-2">
            <label class="field-label">Pharmacy name</label>
            <input type="text" name="name" value="{{ old('name', $pharmacy->name) }}" required class="field-input">
        </div>
        <div>
            <label class="field-label">City</label>
            <input type="text" name="city" value="{{ old('city', $pharmacy->city) }}" class="field-input">
        </div>
        <div>
            <label class="field-label">License number</label>
            <input type="text" name="license_number" value="{{ old('license_number', $pharmacy->license_number) }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Address</label>
            <input type="text" name="address" value="{{ old('address', $pharmacy->address) }}" class="field-input">
        </div>
        <div>
            <label class="field-label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $pharmacy->phone) }}" class="field-input">
        </div>
        <div>
            <label class="field-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $pharmacy->email) }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <label class="field-label">Description</label>
            <textarea name="description" rows="3" class="field-input">{{ old('description', $pharmacy->description) }}</textarea>
        </div>

        @if(auth()->user()->isAdmin())
            <label class="sm:col-span-2 flex items-center gap-2 text-sm" style="color: var(--color-muted);">
                <input type="checkbox" name="is_active" value="1" {{ $pharmacy->is_active ? 'checked' : '' }} style="accent-color: var(--color-mint);">
                Active — visible to patients browsing pharmacies
            </label>
        @endif
    </div>

    <div>
        <button class="capsule-btn">Save changes</button>
        <a href="{{ route('pharmacies.show', $pharmacy) }}" class="ml-3 text-sm font-medium" style="color: var(--color-muted);">Cancel</a>
    </div>
</form>
@endsection
