<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TourFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        $slug  = Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 9999);

        return [
            'country_id'       => Country::factory(),
            'slug'             => $slug,
            'tour_type'        => $this->faker->randomElement(['beach', 'excursion', 'ski', 'adventure']),
            'duration_nights'  => $this->faker->numberBetween(3, 14),
            'meal_type'        => $this->faker->randomElement(['ai', 'bb', 'hb', 'ro']),
            'stars'            => $this->faker->numberBetween(3, 5),
            'price_from'       => $this->faker->numberBetween(300, 2000),
            'status'           => 'active',
            'is_hot'           => false,
            'views'            => 0,
        ];
    }
}
