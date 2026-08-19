<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'pharmacist'], true);
    }

    public function rules(): array
    {
        $pharmacyId = $this->user()->isPharmacist()
            ? $this->user()->pharmacy_id
            : $this->input('pharmacy_id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'description' => ['nullable', 'string'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'barcode' => [
                'nullable', 'string', 'max:100',
                Rule::unique('medicines', 'barcode')
                    ->where(fn ($q) => $q->where('pharmacy_id', $pharmacyId))
                    ->ignore($this->route('medicine')),
            ],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['nullable', 'date', 'after:today'],
            'is_prescription_required' => ['boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
