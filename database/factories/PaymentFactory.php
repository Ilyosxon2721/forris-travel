<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'booking_id'     => Booking::factory(),
            'amount'         => $this->faker->numberBetween(200, 1500),
            'method'         => $this->faker->randomElement(['click', 'payme']),
            'status'         => 'pending',
            'transaction_id' => null,
            'paid_at'        => null,
        ];
    }

    public function success(): static
    {
        return $this->state(fn () => [
            'status'         => 'success',
            'transaction_id' => (string) $this->faker->numberBetween(100000, 999999),
            'paid_at'        => now(),
        ]);
    }

    public function click(): static
    {
        return $this->state(['method' => 'click']);
    }

    public function payme(): static
    {
        return $this->state(['method' => 'payme']);
    }
}
