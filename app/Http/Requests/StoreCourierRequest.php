<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:couriers,email'],
            'phone_number' => ['required', 'string', 'max:32', 'regex:/^\+?[0-9\s().-]{7,32}$/', 'unique:couriers,phone_number'],
            'vehicle_type' => ['required', 'string', Rule::in(['motorcycle', 'car', 'bicycle', 'van'])],
            'vehicle_plate_number' => ['required', 'string', 'max:20', 'unique:couriers,vehicle_plate_number'],
            'level' => ['required', 'integer', 'between:1,5'],
            'service_area' => ['required', 'string', 'max:120'],
            'joined_at' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->trimmed('name'),
            'email' => $this->trimmed('email'),
            'phone_number' => $this->trimmed('phone_number'),
            'vehicle_type' => $this->trimmed('vehicle_type'),
            'vehicle_plate_number' => strtoupper((string) $this->trimmed('vehicle_plate_number')),
            'service_area' => $this->trimmed('service_area'),
        ]);
    }

    private function trimmed(string $key): mixed
    {
        $value = $this->input($key);

        return is_string($value) ? trim($value) : $value;
    }
}
