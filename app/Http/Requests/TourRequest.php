<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tourId = $this->route('tour');

        return [
            // Main
            'slug' => [
                'required', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/',
                Rule::unique('tours', 'slug')->ignore($tourId),
            ],
            'country_id' => ['required', 'exists:countries,id'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'tour_type' => ['required', Rule::in(['beach', 'excursion', 'ski', 'medical', 'adventure', 'honeymoon'])],
            'meal_type' => ['required', Rule::in(['ai', 'uai', 'bb', 'hb', 'fb', 'ro'])],
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'price_from' => ['required', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'gte:price_from'],
            'duration_nights' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['draft', 'active', 'inactive', 'sold_out'])],
            'is_hot' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer'],

            // Translations
            'translations' => ['required', 'array'],
            'translations.ru.title' => ['required', 'string', 'max:255'],
            'translations.ru.description' => ['required', 'string'],
            'translations.ru.itinerary' => ['nullable', 'string'],
            'translations.ru.included' => ['nullable', 'string'],
            'translations.ru.excluded' => ['nullable', 'string'],

            'translations.uz.title' => ['nullable', 'string', 'max:255'],
            'translations.uz.description' => ['nullable', 'string'],
            'translations.uz.itinerary' => ['nullable', 'string'],
            'translations.uz.included' => ['nullable', 'string'],
            'translations.uz.excluded' => ['nullable', 'string'],

            'translations.en.title' => ['nullable', 'string', 'max:255'],
            'translations.en.description' => ['nullable', 'string'],
            'translations.en.itinerary' => ['nullable', 'string'],
            'translations.en.included' => ['nullable', 'string'],
            'translations.en.excluded' => ['nullable', 'string'],

            // Tour Dates
            'dates' => ['nullable', 'array'],
            'dates.*.departure_date' => ['required', 'date'],
            'dates.*.return_date' => ['required', 'date', 'after:dates.*.departure_date'],
            'dates.*.departure_airport' => ['required', 'string', 'max:100'],
            'dates.*.seats_total' => ['required', 'integer', 'min:1'],
            'dates.*.seats_available' => ['required', 'integer', 'min:0'],
            'dates.*.price' => ['required', 'numeric', 'min:0'],
            'dates.*.is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'Slug может содержать только строчные латинские буквы, цифры и дефисы.',
            'translations.ru.title.required' => 'Название тура на русском обязательно.',
            'translations.ru.description.required' => 'Описание тура на русском обязательно.',
            'price_to.gte' => 'Цена "до" должна быть больше или равна цене "от".',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_hot' => $this->boolean('is_hot'),
            'is_featured' => $this->boolean('is_featured'),
            'sort_order' => $this->input('sort_order', 0),
        ]);
    }
}
