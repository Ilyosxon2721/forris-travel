<?php

namespace Database\Factories;

use App\Models\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeFactory extends Factory
{
    protected $model = PromoCode::class;

    public function definition(): array
    {
        return [
            'code'           => strtoupper($this->faker->unique()->bothify('FORRIS##')),
            'discount_type'  => 'percent',
            'discount_value' => $this->faker->numberBetween(5, 30),
            'is_active'      => true,
            'valid_from'     => now()->subMonth(),
            'valid_to'       => now()->addYear(),
            'max_uses'       => null,
            'used_count'     => 0,
        ];
    }

    public function fixed(float $amount = 50): static
    {
        return $this->state(['discount_type' => 'fixed', 'discount_value' => $amount]);
    }

    public function expired(): static
    {
        return $this->state(['valid_from' => now()->subYear(), 'valid_to' => now()->subDay()]);
    }

    public function exhausted(): static
    {
        return $this->state(['max_uses' => 1, 'used_count' => 1]);
    }
}
