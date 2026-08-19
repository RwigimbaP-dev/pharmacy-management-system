@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">Edit Medicine</h1>

<form method="POST" action="{{ route('medicines.update', $medicine) }}" enctype="multipart/form-data" class="card p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $medicine->name) }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Generic name</label>
        <input type="text" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Category ID</label>
        <input type="number" name="category_id" value="{{ old('category_id', $medicine->category_id) }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Supplier ID</label>
        <input type="number" name="supplier_id" value="{{ old('supplier_id', $medicine->supplier_id) }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Manufacturer</label>
        <input type="text" name="manufacturer" value="{{ old('manufacturer', $medicine->manufacturer) }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Batch number</label>
        <input type="text" name="batch_number" value="{{ old('batch_number', $medicine->batch_number) }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Barcode</label>
        <input type="text" name="barcode" value="{{ old('barcode', $medicine->barcode) }}" class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Expiry date</label>
        <input type="date" name="expiry_date" value="{{ old('expiry_date', optional($medicine->expiry_date)->toDateString()) }}" class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Unit price</label>
        <input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price', $medicine->unit_price) }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Cost price</label>
        <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $medicine->cost_price) }}" required class="w-full field-input">
    </div>

    <div>
        <label class="block text-sm mb-1">Quantity</label>
        <input type="number" min="0" name="quantity" value="{{ old('quantity', $medicine->quantity) }}" required class="w-full field-input">
    </div>
    <div>
        <label class="block text-sm mb-1">Reorder level</label>
        <input type="number" min="0" name="reorder_level" value="{{ old('reorder_level', $medicine->reorder_level) }}" required class="w-full field-input">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full field-input">{{ old('description', $medicine->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm mb-1">Replace image</label>
        <input type="file" name="image" accept="image/*" class="w-full field-input">
        @if($medicine->image)
            <img src="{{ asset('storage/' . $medicine->image) }}" class="mt-2 h-16 rounded">
        @endif
    </div>
    <div class="flex items-center gap-2 mt-6">
        <input type="checkbox" name="is_prescription_required" value="1" id="rx" {{ old('is_prescription_required', $medicine->is_prescription_required) ? 'checked' : '' }}>
        <label for="rx" class="text-sm">Prescription required</label>
    </div>

    <div class="md:col-span-2 flex items-center justify-between">
        <div>
            <button class="capsule-btn">Update Medicine</button>
            <a href="{{ route('medicines.show', $medicine) }}" class="ml-3 text-gray-600">Cancel</a>
        </div>
        <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" onsubmit="return confirm('Remove this medicine?')">
            @csrf
            @method('DELETE')
            <button class="text-[#e14b4b]">Remove</button>
        </form>
    </div>
</form>
@endsection
