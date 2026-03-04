<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'user_id'         => User::factory(),
            'booking_type'    => 'tour',
            'reference_id'    => Tour::factory(),
            'reference_type'  => Tour::class,
            'status'          => 'pending',
            'total_price'     => $this->faker->numberBetween(500, 3000),
            'paid_amount'     => 0,
            'discount_amount' => 0,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attr) => [
            'status'      => 'paid',
            'paid_amount' => $attr['total_price'],
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(['status' => 'confirmed']);
    }
}
