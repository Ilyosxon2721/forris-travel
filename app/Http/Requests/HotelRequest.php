<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hotelId = $this->route('hotel');

        return [
            'slug' => [
                'required', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/',
                Rule::unique('hotels', 'slug')->ignore($hotelId),
            ],
            'city_id' => ['required', 'exists:cities,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::in(['draft', 'active', 'inactive'])],

            // Translations
            'translations' => ['required', 'array'],
            'translations.ru.name' => ['required', 'string', 'max:255'],
            'translations.ru.description' => ['required', 'string'],
            'translations.uz.name' => ['nullable', 'string', 'max:255'],
            'translations.uz.description' => ['nullable', 'string'],
            'translations.en.name' => ['nullable', 'string', 'max:255'],
            'translations.en.description' => ['nullable', 'string'],

            // Rooms
            'rooms' => ['nullable', 'array'],
            'rooms.*.room_type' => ['required', 'string', 'max:100'],
            'rooms.*.price_per_night' => ['required', 'numeric', 'min:0'],
            'rooms.*.capacity' => ['required', 'integer', 'min:1'],
            'rooms.*.amenities' => ['nullable', 'string'],
            'rooms.*.is_available' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'Slug может содержать только строчные латинские буквы, цифры и дефисы.',
            'translations.ru.name.required' => 'Название отеля на русском обязательно.',
            'translations.ru.description.required' => 'Описание отеля на русском обязательно.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }
}
