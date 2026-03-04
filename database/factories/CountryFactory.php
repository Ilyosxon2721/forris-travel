<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CountryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'         => ['ru' => $this->faker->country(), 'uz' => $this->faker->country(), 'en' => $this->faker->country()],
            'code'         => strtoupper($this->faker->unique()->lexify('??')),
            'visa_required' => false,
        ];
    }
}
