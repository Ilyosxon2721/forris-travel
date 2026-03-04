<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'flight_number' => ['required', 'string', 'max:20'],
            'airline_name' => ['required', 'string', 'max:255'],
            'airline_logo' => ['nullable', 'string', 'max:255'],
            'origin_city_id' => ['required', 'exists:cities,id'],
            'destination_city_id' => ['required', 'exists:cities,id', 'different:origin_city_id'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['required', 'date', 'after:departure_at'],
            'price' => ['required', 'numeric', 'min:0'],
            'flight_class' => ['required', Rule::in(['economy', 'business', 'first'])],
            'stops' => ['required', 'integer', 'min:0', 'max:5'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination_city_id.different' => 'Город прибытия должен отличаться от города вылета.',
            'arrival_at.after' => 'Время прилёта должно быть позже времени вылета.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
