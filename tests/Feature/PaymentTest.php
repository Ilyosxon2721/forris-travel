<?php

namespace Tests\Feature;

use App\Mail\PaymentReceivedMail;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\TourDate;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private const CLICK_SECRET  = 'click_test_secret';
    private const PAYME_SECRET  = 'payme_test_secret';
    private const SERVICE_ID    = '12345';
    private const USD_RATE      = 12800;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payment.click.secret_key' => self::CLICK_SECRET,
            'payment.click.service_id' => self::SERVICE_ID,
            'payment.payme.secret_key' => self::PAYME_SECRET,
            'payment.usd_to_uzs_rate'  => self::USD_RATE,
        ]);

        Mail::fake();
    }

    // ── Click: Prepare (action=0) ────────────────────────────────────

    #[Test]
    public function click_prepare_returns_ok_with_valid_signature(): void
    {
        $payment = $this->makeClickPayment(500);

        $data = $this->clickPrepareData($payment);

        $this->postJson('/api/payments/click/prepare', $data)
             ->assertOk()
             ->assertJsonFragment([
                 'merchant_prepare_id' => $payment->id,
                 'error'               => 0,
             ]);

        $this->assertDatabaseHas('payments', [
            'id'     => $payment->id,
            'status' => 'processing',
        ]);
    }

    #[Test]
    public function click_prepare_rejects_invalid_signature(): void
    {
        $payment = $this->makeClickPayment(500);

        $data = $this->clickPrepareData($payment);
        $data['sign_string'] = 'invalidsignature';

        $this->postJson('/api/payments/click/prepare', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -1]);
    }

    #[Test]
    public function click_prepare_rejects_nonexistent_payment(): void
    {
        $data = $this->clickPrepareData(null, merchantTransId: '99999');

        $this->postJson('/api/payments/click/prepare', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -5]);
    }

    #[Test]
    public function click_prepare_rejects_already_paid_booking(): void
    {
        $booking = Booking::factory()->create([
            'total_price' => 500,
            'paid_amount' => 500,
            'status'      => 'paid',
        ]);
        $payment = Payment::factory()->click()->create([
            'booking_id' => $booking->id,
            'amount'     => 500,
            'status'     => 'pending',
        ]);

        $data = $this->clickPrepareData($payment);

        $this->postJson('/api/payments/click/prepare', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -4]);
    }

    #[Test]
    public function click_prepare_marks_payment_failed_when_error_negative(): void
    {
        $payment = $this->makeClickPayment(500);

        $data = $this->clickPrepareData($payment);
        $data['error']      = -1;
        $data['error_note'] = 'User cancelled';
        // Recalculate sign with updated error
        $data['sign_string'] = md5(
            $data['click_trans_id']
            . $data['service_id']
            . self::CLICK_SECRET
            . $data['merchant_trans_id']
            . $data['amount']
            . $data['action']
            . $data['sign_time']
        );

        $this->postJson('/api/payments/click/prepare', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -9]);

        $this->assertDatabaseHas('payments', [
            'id'     => $payment->id,
            'status' => 'failed',
        ]);
    }

    // ── Click: Complete (action=1) ───────────────────────────────────

    #[Test]
    public function click_complete_marks_payment_success(): void
    {
        $booking = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 0]);
        $payment = Payment::factory()->click()->create([
            'booking_id'     => $booking->id,
            'amount'         => 500,
            'status'         => 'processing',
            'transaction_id' => '11111',
        ]);

        $data = $this->clickCompleteData($payment);

        $this->postJson('/api/payments/click/complete', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => 0]);

        $this->assertDatabaseHas('payments', [
            'id'     => $payment->id,
            'status' => 'success',
        ]);
    }

    #[Test]
    public function click_complete_increments_booking_paid_amount(): void
    {
        $booking = Booking::factory()->create(['total_price' => 1000, 'paid_amount' => 0]);
        $payment = Payment::factory()->click()->create([
            'booking_id'     => $booking->id,
            'amount'         => 600,
            'status'         => 'processing',
            'transaction_id' => '22222',
        ]);

        $this->postJson('/api/payments/click/complete', $this->clickCompleteData($payment))
             ->assertOk();

        $booking->refresh();
        $this->assertEquals(600, $booking->paid_amount);
        $this->assertEquals('pending', $booking->status); // partial payment — status unchanged
    }

    #[Test]
    public function click_complete_sets_booking_paid_when_fully_paid(): void
    {
        $booking = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 0]);
        $payment = Payment::factory()->click()->create([
            'booking_id'     => $booking->id,
            'amount'         => 500,
            'status'         => 'processing',
            'transaction_id' => '33333',
        ]);

        $this->postJson('/api/payments/click/complete', $this->clickCompleteData($payment))
             ->assertOk();

        $booking->refresh();
        $this->assertEquals('paid', $booking->status);
    }

    #[Test]
    public function click_complete_sends_payment_received_email(): void
    {
        $user    = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id'     => $user->id,
            'total_price' => 500,
            'paid_amount' => 0,
        ]);
        $payment = Payment::factory()->click()->create([
            'booking_id'     => $booking->id,
            'amount'         => 500,
            'status'         => 'processing',
            'transaction_id' => '44444',
        ]);

        $this->postJson('/api/payments/click/complete', $this->clickCompleteData($payment));

        Mail::assertQueued(PaymentReceivedMail::class, fn ($mail) =>
            $mail->hasTo($user->email)
        );
    }

    #[Test]
    public function click_complete_rejects_invalid_signature(): void
    {
        $payment = Payment::factory()->click()->create(['status' => 'processing', 'transaction_id' => '55555']);

        $data = $this->clickCompleteData($payment);
        $data['sign_string'] = 'badsign';

        $this->postJson('/api/payments/click/complete', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -1]);
    }

    #[Test]
    public function click_complete_rejects_already_paid(): void
    {
        $payment = Payment::factory()->click()->success()->create();

        $data = $this->clickCompleteData($payment);

        $this->postJson('/api/payments/click/complete', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -4]);
    }

    #[Test]
    public function click_complete_marks_failed_when_error_negative(): void
    {
        $payment = Payment::factory()->click()->create(['status' => 'processing', 'transaction_id' => '66666']);

        $data = $this->clickCompleteData($payment);
        $data['error']      = -6;
        $data['error_note'] = 'Timeout';
        // Recalculate sign for action=1
        $data['sign_string'] = md5(
            $data['click_trans_id']
            . $data['service_id']
            . self::CLICK_SECRET
            . $data['merchant_trans_id']
            . $data['merchant_prepare_id']
            . $data['amount']
            . $data['action']
            . $data['sign_time']
        );

        $this->postJson('/api/payments/click/complete', $data)
             ->assertOk()
             ->assertJsonFragment(['error' => -9]);

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'failed']);
    }

    // ── Payme: Authentication ────────────────────────────────────────

    #[Test]
    public function payme_rejects_request_without_auth(): void
    {
        $this->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', []))
             ->assertOk()
             ->assertJsonPath('error.code', -32504);
    }

    #[Test]
    public function payme_rejects_wrong_password(): void
    {
        $this->withPaymeAuth('wrong_secret')
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', []))
             ->assertOk()
             ->assertJsonPath('error.code', -32504);
    }

    // ── Payme: CheckPerformTransaction ──────────────────────────────

    #[Test]
    public function payme_check_perform_returns_allow_true_for_valid_order(): void
    {
        $booking = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 0]);
        $tiyin   = 500 * self::USD_RATE * 100;

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', [
                 'amount'  => $tiyin,
                 'account' => ['booking_id' => $booking->id],
             ]))
             ->assertOk()
             ->assertJsonPath('result.allow', true);
    }

    #[Test]
    public function payme_check_perform_rejects_invalid_amount(): void
    {
        $booking = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 0]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', [
                 'amount'  => 999999, // wrong amount
                 'account' => ['booking_id' => $booking->id],
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31001);
    }

    #[Test]
    public function payme_check_perform_rejects_nonexistent_order(): void
    {
        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', [
                 'amount'  => 100000,
                 'account' => ['booking_id' => 99999],
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31050);
    }

    #[Test]
    public function payme_check_perform_rejects_already_paid_order(): void
    {
        $booking = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 500, 'status' => 'paid']);
        // remaining=0, so expectedTiyin=0 — send 0 to pass amount validation and hit isPaid() check
        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckPerformTransaction', [
                 'amount'  => 0,
                 'account' => ['booking_id' => $booking->id],
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31051);
    }

    // ── Payme: CreateTransaction ─────────────────────────────────────

    #[Test]
    public function payme_create_transaction_sets_payment_processing(): void
    {
        $booking     = Booking::factory()->create(['total_price' => 500, 'paid_amount' => 0]);
        $tiyin       = 500 * self::USD_RATE * 100;
        $paymeTransId = 'payme_tx_' . time();

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CreateTransaction', [
                 'id'      => $paymeTransId,
                 'time'    => now()->getPreciseTimestamp(3),
                 'amount'  => $tiyin,
                 'account' => ['booking_id' => $booking->id],
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', 1);

        $this->assertDatabaseHas('payments', [
            'transaction_id' => $paymeTransId,
            'status'         => 'processing',
        ]);
    }

    #[Test]
    public function payme_create_transaction_returns_existing_if_same_id(): void
    {
        $payment = Payment::factory()->payme()->create([
            'status'         => 'processing',
            'transaction_id' => 'payme_existing_tx',
        ]);
        $booking = $payment->booking;
        $tiyin   = (int) round($booking->total_price * self::USD_RATE * 100);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CreateTransaction', [
                 'id'      => 'payme_existing_tx',
                 'time'    => now()->getPreciseTimestamp(3),
                 'amount'  => $tiyin,
                 'account' => ['booking_id' => $booking->id],
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', 1)
             ->assertJsonPath('result.transaction', (string) $payment->id);
    }

    // ── Payme: PerformTransaction ────────────────────────────────────

    #[Test]
    public function payme_perform_transaction_marks_payment_success(): void
    {
        $payment = Payment::factory()->payme()->create([
            'status'         => 'processing',
            'transaction_id' => 'payme_perform_tx',
        ]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('PerformTransaction', [
                 'id' => 'payme_perform_tx',
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', 2);

        $this->assertDatabaseHas('payments', [
            'id'     => $payment->id,
            'status' => 'success',
        ]);
    }

    #[Test]
    public function payme_perform_transaction_is_idempotent(): void
    {
        $payment = Payment::factory()->payme()->success()->create([
            'transaction_id' => 'payme_idempotent_tx',
        ]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('PerformTransaction', [
                 'id' => 'payme_idempotent_tx',
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', 2)
             ->assertJsonPath('result.transaction', (string) $payment->id);
    }

    #[Test]
    public function payme_perform_transaction_returns_error_for_unknown_id(): void
    {
        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('PerformTransaction', [
                 'id' => 'nonexistent_tx_id',
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31003);
    }

    // ── Payme: CancelTransaction ─────────────────────────────────────

    #[Test]
    public function payme_cancel_transaction_marks_payment_failed(): void
    {
        $payment = Payment::factory()->payme()->create([
            'status'         => 'processing',
            'transaction_id' => 'payme_cancel_tx',
        ]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CancelTransaction', [
                 'id'     => 'payme_cancel_tx',
                 'reason' => 5,
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', -1);

        $this->assertDatabaseHas('payments', [
            'id'     => $payment->id,
            'status' => 'failed',
        ]);
    }

    #[Test]
    public function payme_cancel_transaction_cannot_cancel_performed(): void
    {
        Payment::factory()->payme()->success()->create([
            'transaction_id' => 'payme_performed_tx',
        ]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CancelTransaction', [
                 'id'     => 'payme_performed_tx',
                 'reason' => 5,
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31007);
    }

    // ── Payme: CheckTransaction ──────────────────────────────────────

    #[Test]
    public function payme_check_transaction_returns_state_for_processing(): void
    {
        Payment::factory()->payme()->create([
            'status'         => 'processing',
            'transaction_id' => 'payme_check_tx',
        ]);

        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckTransaction', [
                 'id' => 'payme_check_tx',
             ]))
             ->assertOk()
             ->assertJsonPath('result.state', 1);
    }

    #[Test]
    public function payme_check_transaction_returns_not_found_for_unknown(): void
    {
        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('CheckTransaction', [
                 'id' => 'unknown_tx',
             ]))
             ->assertOk()
             ->assertJsonPath('error.code', -31003);
    }

    // ── Payme: Unknown method ────────────────────────────────────────

    #[Test]
    public function payme_returns_method_not_found_for_unknown_method(): void
    {
        $this->withPaymeAuth()
             ->postJson('/api/payments/payme', $this->paymeRequest('SomeUnknownMethod', []))
             ->assertOk()
             ->assertJsonPath('error.code', -32601);
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function makeClickPayment(float $amount): Payment
    {
        $booking = Booking::factory()->create(['total_price' => $amount, 'paid_amount' => 0]);

        return Payment::factory()->click()->create([
            'booking_id' => $booking->id,
            'amount'     => $amount,
            'status'     => 'pending',
        ]);
    }

    private function clickPrepareData(?Payment $payment, ?string $merchantTransId = null): array
    {
        $clickTransId  = '987654321';
        $merchantId    = $merchantTransId ?? (string) ($payment?->id ?? '1');
        $amount        = $payment?->amount ?? 500;
        $action        = 0;
        $signTime      = now()->format('Y-m-d H:i:s');

        $sign = md5(
            $clickTransId
            . self::SERVICE_ID
            . self::CLICK_SECRET
            . $merchantId
            . $amount
            . $action
            . $signTime
        );

        return [
            'click_trans_id'    => $clickTransId,
            'service_id'        => self::SERVICE_ID,
            'click_paydoc_id'   => '111111',
            'merchant_trans_id' => $merchantId,
            'amount'            => $amount,
            'action'            => $action,
            'error'             => 0,
            'error_note'        => 'Success',
            'sign_time'         => $signTime,
            'sign_string'       => $sign,
        ];
    }

    private function clickCompleteData(Payment $payment): array
    {
        $clickTransId = $payment->transaction_id ?? '987654321';
        $merchantId   = (string) $payment->id;
        $prepareId    = (string) $payment->id;
        $amount       = $payment->amount;
        $action       = 1;
        $signTime     = now()->format('Y-m-d H:i:s');

        $sign = md5(
            $clickTransId
            . self::SERVICE_ID
            . self::CLICK_SECRET
            . $merchantId
            . $prepareId
            . $amount
            . $action
            . $signTime
        );

        return [
            'click_trans_id'      => $clickTransId,
            'service_id'          => self::SERVICE_ID,
            'click_paydoc_id'     => '111111',
            'merchant_trans_id'   => $merchantId,
            'merchant_prepare_id' => $prepareId,
            'amount'              => $amount,
            'action'              => $action,
            'error'               => 0,
            'error_note'          => 'Success',
            'sign_time'           => $signTime,
            'sign_string'         => $sign,
        ];
    }

    private function paymeRequest(string $method, array $params): array
    {
        return [
            'jsonrpc' => '2.0',
            'id'      => rand(1, 9999),
            'method'  => $method,
            'params'  => $params,
        ];
    }

    private function withPaymeAuth(string $secret = self::PAYME_SECRET): static
    {
        $encoded = base64_encode('Paycom:' . $secret);

        return $this->withHeaders(['Authorization' => 'Basic ' . $encoded]);
    }
}
