<?php

namespace Tests\Unit;

use App\Models\Booking;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BookingModelTest extends TestCase
{
    #[Test]
    public function booking_number_is_generated_automatically(): void
    {
        $booking = new Booking();
        $booking->forceFill([
            'user_id'        => 1,
            'booking_type'   => 'tour',
            'reference_id'   => 1,
            'reference_type' => 'App\Models\Tour',
            'status'         => 'pending',
            'total_price'    => 1000,
            'paid_amount'    => 0,
            'discount_amount' => 0,
        ]);

        // Simulate the booted event logic
        $number = Booking::generateBookingNumber();
        $this->assertStringStartsWith('FT-', $number);
        $this->assertMatchesRegularExpression('/^FT-\d{8}-\d{5}$/', $number);
    }

    #[Test]
    public function is_paid_returns_true_when_fully_paid(): void
    {
        $booking = new Booking();
        $booking->total_price = 1000;
        $booking->paid_amount = 1000;

        $this->assertTrue($booking->isPaid());
    }

    #[Test]
    public function is_paid_returns_false_when_partially_paid(): void
    {
        $booking = new Booking();
        $booking->total_price = 1000;
        $booking->paid_amount = 500;

        $this->assertFalse($booking->isPaid());
    }

    #[Test]
    public function remaining_amount_is_calculated_correctly(): void
    {
        $booking = new Booking();
        $booking->total_price = 1500;
        $booking->paid_amount = 400;

        $this->assertEquals(1100.0, $booking->remainingAmount());
    }

    #[Test]
    public function remaining_amount_never_goes_negative(): void
    {
        $booking = new Booking();
        $booking->total_price = 500;
        $booking->paid_amount = 600; // overpaid

        $this->assertEquals(0.0, $booking->remainingAmount());
    }
}
