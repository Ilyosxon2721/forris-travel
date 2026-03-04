<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Payme Business API (JSON-RPC 2.0)
 * Docs: https://developer.help.paycom.uz/
 */
class PaymeController extends Controller
{
    // Payme error codes
    private const ERROR_INSUFFICIENT_PRIVILEGE = -32504;
    private const ERROR_INVALID_JSON           = -32700;
    private const ERROR_METHOD_NOT_FOUND       = -32601;
    private const ERROR_INVALID_AMOUNT         = -31001;
    private const ERROR_TX_NOT_FOUND           = -31003;
    private const ERROR_ORDER_NOT_FOUND        = -31050;
    private const ERROR_ORDER_ALREADY_PAID     = -31051;
    private const ERROR_COULD_NOT_CANCEL       = -31007;

    // Transaction states
    private const STATE_CREATED   = 1;
    private const STATE_PERFORMED = 2;
    private const STATE_CANCELLED = -1;
    private const STATE_CANCELLED_AFTER_PERFORM = -2;

    private const REASON_RECIPIENT_CANCELLED = 5;

    /**
     * Main JSON-RPC endpoint.
     * POST /api/v1/payments/payme
     */
    public function handle(Request $request): JsonResponse
    {
        // Authenticate via HTTP Basic (login=Paycom, password=key)
        if (! $this->authenticate($request)) {
            Log::warning('Payme auth failed');

            return $this->error(null, self::ERROR_INSUFFICIENT_PRIVILEGE, 'Insufficient privilege to perform this method.');
        }

        $body = $request->json()->all();
        Log::info('Payme request', $body);

        $id     = $body['id']     ?? null;
        $method = $body['method'] ?? null;
        $params = $body['params'] ?? [];

        return match ($method) {
            'CheckPerformTransaction' => $this->checkPerformTransaction($id, $params),
            'CreateTransaction'       => $this->createTransaction($id, $params),
            'PerformTransaction'      => $this->performTransaction($id, $params),
            'CancelTransaction'       => $this->cancelTransaction($id, $params),
            'CheckTransaction'        => $this->checkTransaction($id, $params),
            'GetStatement'            => $this->getStatement($id, $params),
            default                   => $this->error($id, self::ERROR_METHOD_NOT_FOUND, 'Method not found.'),
        };
    }

    // ── Methods ────────────────────────────────────────────────────────

    private function checkPerformTransaction(mixed $id, array $params): JsonResponse
    {
        [$booking, $payment, $err] = $this->findOrder($params);

        if ($err) {
            return $this->error($id, $err['code'], $err['message']);
        }

        if ($booking->isPaid()) {
            return $this->error($id, self::ERROR_ORDER_ALREADY_PAID, 'Order already paid.');
        }

        return $this->result($id, ['allow' => true]);
    }

    private function createTransaction(mixed $id, array $params): JsonResponse
    {
        [$booking, $payment, $err] = $this->findOrder($params);

        if ($err) {
            return $this->error($id, $err['code'], $err['message']);
        }

        if ($booking->isPaid()) {
            return $this->error($id, self::ERROR_ORDER_ALREADY_PAID, 'Order already paid.');
        }

        $paymeTransId = $params['id'];

        // Check if transaction already created for this Payme trans ID
        $existing = Payment::where('transaction_id', $paymeTransId)->first();

        if ($existing) {
            if ($existing->status === 'failed') {
                return $this->error($id, self::ERROR_COULD_NOT_CANCEL, 'Transaction cancelled.');
            }

            return $this->result($id, [
                'create_time'  => $existing->created_at->getPreciseTimestamp(3),
                'transaction'  => (string) $existing->id,
                'state'        => self::STATE_CREATED,
            ]);
        }

        // Create new payment record
        $payment->update([
            'status'         => 'processing',
            'transaction_id' => $paymeTransId,
            'response_data'  => ['payme_amount' => $params['amount'], 'payme_account' => $params['account'] ?? []],
        ]);

        return $this->result($id, [
            'create_time' => $payment->updated_at->getPreciseTimestamp(3),
            'transaction' => (string) $payment->id,
            'state'       => self::STATE_CREATED,
        ]);
    }

    private function performTransaction(mixed $id, array $params): JsonResponse
    {
        $payment = Payment::where('transaction_id', $params['id'])->first();

        if (! $payment) {
            return $this->error($id, self::ERROR_TX_NOT_FOUND, 'Transaction not found.');
        }

        if ($payment->status === 'success') {
            return $this->result($id, [
                'perform_time' => $payment->paid_at->getPreciseTimestamp(3),
                'transaction'  => (string) $payment->id,
                'state'        => self::STATE_PERFORMED,
            ]);
        }

        if ($payment->status === 'failed') {
            return $this->error($id, self::ERROR_COULD_NOT_CANCEL, 'Transaction already cancelled.');
        }

        $payment->update([
            'status'  => 'success',
            'paid_at' => now(),
        ]);

        $booking = $payment->booking;
        $booking->increment('paid_amount', $payment->amount);

        if ($booking->remainingAmount() <= 0) {
            $booking->update(['status' => 'paid']);
        }

        return $this->result($id, [
            'perform_time' => $payment->paid_at->getPreciseTimestamp(3),
            'transaction'  => (string) $payment->id,
            'state'        => self::STATE_PERFORMED,
        ]);
    }

    private function cancelTransaction(mixed $id, array $params): JsonResponse
    {
        $payment = Payment::where('transaction_id', $params['id'])->first();

        if (! $payment) {
            return $this->error($id, self::ERROR_TX_NOT_FOUND, 'Transaction not found.');
        }

        if ($payment->status === 'success') {
            // Cannot cancel already performed
            return $this->error($id, self::ERROR_COULD_NOT_CANCEL, 'Cannot cancel performed transaction.');
        }

        $payment->update([
            'status'        => 'failed',
            'response_data' => array_merge($payment->response_data ?? [], ['cancel_reason' => $params['reason'] ?? null]),
        ]);

        return $this->result($id, [
            'cancel_time' => now()->getPreciseTimestamp(3),
            'transaction' => (string) $payment->id,
            'state'       => self::STATE_CANCELLED,
        ]);
    }

    private function checkTransaction(mixed $id, array $params): JsonResponse
    {
        $payment = Payment::where('transaction_id', $params['id'])->first();

        if (! $payment) {
            return $this->error($id, self::ERROR_TX_NOT_FOUND, 'Transaction not found.');
        }

        $state = match ($payment->status) {
            'processing' => self::STATE_CREATED,
            'success'    => self::STATE_PERFORMED,
            'failed'     => self::STATE_CANCELLED,
            default      => self::STATE_CANCELLED,
        };

        return $this->result($id, [
            'create_time'  => $payment->created_at->getPreciseTimestamp(3),
            'perform_time' => $payment->paid_at?->getPreciseTimestamp(3) ?? 0,
            'cancel_time'  => $payment->status === 'failed' ? $payment->updated_at->getPreciseTimestamp(3) : 0,
            'transaction'  => (string) $payment->id,
            'state'        => $state,
            'reason'       => $payment->status === 'failed' ? self::REASON_RECIPIENT_CANCELLED : null,
        ]);
    }

    private function getStatement(mixed $id, array $params): JsonResponse
    {
        $from = now()->setTimestampMs($params['from'] ?? 0);
        $to   = now()->setTimestampMs($params['to'] ?? 0);

        $payments = Payment::where('method', 'payme')
            ->where('status', 'success')
            ->whereBetween('paid_at', [$from, $to])
            ->get();

        $transactions = $payments->map(fn (Payment $p) => [
            'id'           => $p->transaction_id,
            'time'         => $p->created_at->getPreciseTimestamp(3),
            'amount'       => (int) round($p->amount * config('payment.usd_to_uzs_rate') * 100),
            'account'      => ['booking_id' => $p->booking_id],
            'create_time'  => $p->created_at->getPreciseTimestamp(3),
            'perform_time' => $p->paid_at?->getPreciseTimestamp(3) ?? 0,
            'cancel_time'  => 0,
            'transaction'  => (string) $p->id,
            'state'        => self::STATE_PERFORMED,
            'reason'       => null,
        ]);

        return $this->result($id, ['transactions' => $transactions]);
    }

    // ── Helpers ────────────────────────────────────────────────────────

    /**
     * Find booking + pending payment by account params.
     * Returns [$booking, $payment, $error|null]
     */
    private function findOrder(array $params): array
    {
        $bookingId = $params['account']['booking_id'] ?? null;
        $paymentId = $params['account']['payment_id'] ?? null;
        $amount    = $params['amount'] ?? 0; // in tiyin

        if (! $bookingId) {
            return [null, null, ['code' => self::ERROR_ORDER_NOT_FOUND, 'message' => 'booking_id is required.']];
        }

        $booking = Booking::find($bookingId);

        if (! $booking) {
            return [null, null, ['code' => self::ERROR_ORDER_NOT_FOUND, 'message' => 'Order not found.']];
        }

        // Validate amount (tiyin → UZS → USD)
        $expectedUzs   = round($booking->remainingAmount() * config('payment.usd_to_uzs_rate'));
        $expectedTiyin = $expectedUzs * 100;

        if (abs($amount - $expectedTiyin) > 100) { // allow 1 UZS rounding diff
            return [null, null, ['code' => self::ERROR_INVALID_AMOUNT, 'message' => 'Incorrect amount.']];
        }

        $payment = $paymentId
            ? Payment::find($paymentId)
            : Payment::where('booking_id', $booking->id)->where('method', 'payme')->where('status', 'pending')->latest()->first();

        if (! $payment) {
            // Create new payment record if not found
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount'     => $booking->remainingAmount(),
                'method'     => 'payme',
                'status'     => 'pending',
            ]);
        }

        return [$booking, $payment, null];
    }

    private function authenticate(Request $request): bool
    {
        $authHeader = $request->header('Authorization', '');

        if (! str_starts_with($authHeader, 'Basic ')) {
            return false;
        }

        $decoded  = base64_decode(substr($authHeader, 6));
        $parts    = explode(':', $decoded, 2);
        $password = $parts[1] ?? '';

        return hash_equals(config('payment.payme.secret_key', ''), $password);
    }

    private function result(mixed $id, array $result): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'result'  => $result,
        ]);
    }

    private function error(mixed $id, int $code, string $message): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'error'   => [
                'code'    => $code,
                'message' => ['ru' => $message, 'uz' => $message, 'en' => $message],
            ],
        ]);
    }
}
