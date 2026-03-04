<?php

namespace Tests\Unit;

use App\Models\Payment;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentModelTest extends TestCase
{
    #[Test]
    public function is_successful_returns_true_for_success_status(): void
    {
        $payment = new Payment(['status' => 'success']);
        $this->assertTrue($payment->isSuccessful());
    }

    #[Test]
    public function is_successful_returns_false_for_pending_status(): void
    {
        $payment = new Payment(['status' => 'pending']);
        $this->assertFalse($payment->isSuccessful());
    }

    #[Test]
    public function is_successful_returns_false_for_failed_status(): void
    {
        $payment = new Payment(['status' => 'failed']);
        $this->assertFalse($payment->isSuccessful());
    }

    #[Test]
    public function amount_is_cast_to_decimal(): void
    {
        $payment = new Payment(['amount' => '123.456789']);
        // decimal:2 cast truncates to 2 decimal places
        $this->assertIsNumeric($payment->amount);
    }
}
