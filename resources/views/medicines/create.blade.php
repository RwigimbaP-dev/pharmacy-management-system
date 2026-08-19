@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">Add Medicine</h1>

<form method="POST" action="{{ route('medicines.store') }}" enctype="multipart/form-data" class="card p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf

    @if(auth()->user()->isAdmin())
        <div class="md:col-span-2">
            <label class="block text-sm mb-1">Pharmacy</label>
            <select name="pharmacy_id" required class="w-full field-input">
                <option value="">Select a pharmacy...</option>
                @foreach($pharmacies as $pharmacy)
                    <option value="{{ $pharmacy->id }}" {{ (string) old('pharmacy_id') === (string) $pharmacy->id ? 'selected' : '' }}>{{ $pharmacy->name }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div>
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Generic name</label>
        <input type="text" name="generic_name" value="{{ old('generic_name') }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Category ID</label>
        <input type="number" name="category_id" value="{{ old('category_id') }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Supplier ID</label>
        <input type="number" name="supplier_id" value="{{ old('supplier_id') }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Manufacturer</label>
        <input type="text" name="manufacturer" value="{{ old('manufacturer') }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Batch number</label>
        <input type="text" name="batch_number" value="{{ old('batch_number') }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Barcode</label>
        <input type="text" name="barcode" value="{{ old('barcode') }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Expiry date</label>
        <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Unit price</label>
        <input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price') }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Cost price</label>
        <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price') }}" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Quantity</label>
        <input type="number" min="0" name="quantity" value="{{ old('quantity', 0) }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Reorder level</label>
        <input type="number" min="0" name="reorder_level" value="{{ old('reorder_level', 10) }}" required class="w-full field-input">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full field-input">{{ old('description') }}</textarea>
    </div>

    <div>
        <label class="block text-sm mb-1">Image</label>
        <input type="file" name="image" accept="image/*" class="w-full field-input">
    </div>
    <div class="flex items-center gap-2 mt-6">
        <input type="checkbox" name="is_prescription_required" value="1" id="rx">
        <label for="rx" class="text-sm">Prescription required</label>
    </div>

    <div class="md:col-span-2">
        <button class="capsule-btn">Save Medicine</button>
        <a href="{{ route('medicines.index') }}" class="ml-3 text-gray-600">Cancel</a>
    </div>
</form>
@endsection
