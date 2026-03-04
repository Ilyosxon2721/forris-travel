<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

class TourDateFactory extends Factory
{
    public function definition(): array
    {
        $departure = $this->faker->dateTimeBetween('+7 days', '+90 days');
        $nights    = $this->faker->numberBetween(3, 14);
        $return    = (clone $departure)->modify("+{$nights} days");

        return [
            'tour_id'          => Tour::factory(),
            'departure_date'   => $departure->format('Y-m-d'),
            'return_date'      => $return->format('Y-m-d'),
            'departure_airport' => $this->faker->randomElement(['TAS', 'SKD', 'FEG']),
            'seats_total'      => 20,
            'seats_available'  => 15,
            'price'            => $this->faker->numberBetween(400, 1500),
            'is_active'        => true,
        ];
    }
}
