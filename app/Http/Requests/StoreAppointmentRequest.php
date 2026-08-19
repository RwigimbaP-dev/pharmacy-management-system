<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'patient';
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => [
                'required',
                'date_format:H:i',
                Rule::unique('appointments')->where(
                    fn ($q) => $q->where('doctor_id', $this->doctor_id)
                        ->where('appointment_date', $this->appointment_date)
                        ->whereIn('status', ['pending', 'confirmed'])
                ),
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_time.unique' => 'This time slot is already booked. Please choose another.',
        ];
    }
}
