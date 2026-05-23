<?php

namespace App\Http\Requests;

use App\Models\Courier;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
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
        /** @var Courier|null $courier */
        $courier = $this->route('courier');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'email' => ['sometimes', 'required', 'email:rfc', 'max:255', Rule::unique('couriers', 'email')->ignore($courier)],
            'phone_number' => ['sometimes', 'required', 'string', 'max:32', 'regex:/^\+?[0-9\s().-]{7,32}$/', Rule::unique('couriers', 'phone_number')->ignore($courier)],
            'vehicle_type' => ['sometimes', 'required', 'string', Rule::in(['motorcycle', 'car', 'bicycle', 'van'])],
            'vehicle_plate_number' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('couriers', 'vehicle_plate_number')->ignore($courier)],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'service_area' => ['sometimes', 'required', 'string', 'max:120'],
            'joined_at' => ['sometimes', 'required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $normalizable = [
            'name',
            'email',
            'phone_number',
            'vehicle_type',
            'vehicle_plate_number',
            'service_area',
        ];

        $normalized = [];

        foreach ($normalizable as $key) {
            if ($this->has($key)) {
                $normalized[$key] = $key === 'vehicle_plate_number'
                    ? strtoupper((string) $this->trimmed($key))
                    : $this->trimmed($key);
            }
        }

        $this->merge($normalized);
    }

    private function trimmed(string $key): mixed
    {
        $value = $this->input($key);

        return is_string($value) ? trim($value) : $value;
    }
}
