<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PaymentReceivedMail;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Click Merchant API v2
 * Docs: https://docs.click.uz/
 */
class ClickController extends Controller
{
    private const ERROR_OK             = 0;
    private const ERROR_SIGN           = -1;
    private const ERROR_ALREADY_PAID   = -4;
    private const ERROR_USER_NOT_FOUND = -5;
    private const ERROR_TX_NOT_FOUND   = -6;
    private const ERROR_FAILED         = -9;
    private const ERROR_TX_CANCELLED   = -9;

    /**
     * Step 1 — PREPARE (action=0)
     * POST /api/v1/payments/click/prepare
     */
    public function prepare(Request $request): JsonResponse
    {
        Log::info('Click prepare', $request->all());

        $data = $request->validate([
            'click_trans_id'   => ['required'],
            'service_id'       => ['required'],
            'click_paydoc_id'  => ['required'],
            'merchant_trans_id' => ['required'],
            'amount'           => ['required', 'numeric'],
            'action'           => ['required', 'integer'],
            'error'            => ['required', 'integer'],
            'error_note'       => ['required'],
            'sign_time'        => ['required'],
            'sign_string'      => ['required'],
        ]);

        // Verify signature
        if (! $this->verifySign($data, 0)) {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], null, self::ERROR_SIGN, 'Invalid sign');
        }

        // Find our pending payment record
        $payment = Payment::find($data['merchant_trans_id']);

        if (! $payment || $payment->method !== 'click') {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], null, self::ERROR_USER_NOT_FOUND, 'Payment not found');
        }

        $booking = $payment->booking;

        if (! $booking) {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $payment->id, self::ERROR_USER_NOT_FOUND, 'Booking not found');
        }

        if ($booking->isPaid()) {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $payment->id, self::ERROR_ALREADY_PAID, 'Already paid');
        }

        if ($data['error'] < 0) {
            $payment->update(['status' => 'failed', 'response_data' => $data]);

            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $payment->id, self::ERROR_FAILED, 'Click error: ' . $data['error_note']);
        }

        // Save Click transaction ID
        $payment->update([
            'status'         => 'processing',
            'transaction_id' => $data['click_trans_id'],
            'response_data'  => $data,
        ]);

        return response()->json([
            'click_trans_id'      => $data['click_trans_id'],
            'merchant_trans_id'   => $data['merchant_trans_id'],
            'merchant_prepare_id' => $payment->id,
            'error'               => self::ERROR_OK,
            'error_note'          => 'Success',
        ]);
    }

    /**
     * Step 2 — COMPLETE (action=1)
     * POST /api/v1/payments/click/complete
     */
    public function complete(Request $request): JsonResponse
    {
        Log::info('Click complete', $request->all());

        $data = $request->validate([
            'click_trans_id'      => ['required'],
            'service_id'          => ['required'],
            'click_paydoc_id'     => ['required'],
            'merchant_trans_id'   => ['required'],
            'merchant_prepare_id' => ['required'],
            'amount'              => ['required', 'numeric'],
            'action'              => ['required', 'integer'],
            'error'               => ['required', 'integer'],
            'error_note'          => ['required'],
            'sign_time'           => ['required'],
            'sign_string'         => ['required'],
        ]);

        // Verify signature (action=1)
        if (! $this->verifySign($data, 1)) {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $data['merchant_prepare_id'], self::ERROR_SIGN, 'Invalid sign');
        }

        $payment = Payment::find($data['merchant_prepare_id']);

        if (! $payment || $payment->method !== 'click') {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $data['merchant_prepare_id'], self::ERROR_TX_NOT_FOUND, 'Payment not found');
        }

        if ($payment->status === 'success') {
            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $payment->id, self::ERROR_ALREADY_PAID, 'Already paid');
        }

        if ($data['error'] < 0) {
            $payment->update(['status' => 'failed', 'response_data' => array_merge($payment->response_data ?? [], $data)]);

            return $this->clickError($data['click_trans_id'], $data['merchant_trans_id'], $payment->id, self::ERROR_TX_CANCELLED, 'Payment cancelled');
        }

        // Mark payment successful
        $payment->update([
            'status'        => 'success',
            'paid_at'       => now(),
            'response_data' => array_merge($payment->response_data ?? [], $data),
        ]);

        // Update booking
        $booking = $payment->booking;
        $booking->increment('paid_amount', $payment->amount);

        if ($booking->remainingAmount() <= 0) {
            $booking->update(['status' => 'paid']);
        }

        // Email notification
        if ($booking->user?->email) {
            Mail::to($booking->user->email)->queue(new PaymentReceivedMail($payment));
        }

        return response()->json([
            'click_trans_id'     => $data['click_trans_id'],
            'merchant_trans_id'  => $data['merchant_trans_id'],
            'merchant_confirm_id' => $payment->id,
            'error'              => self::ERROR_OK,
            'error_note'         => 'Success',
        ]);
    }

    // ── Helpers ────────────────────────────────────────────────────────

    private function verifySign(array $data, int $action): bool
    {
        $secretKey = config('payment.click.secret_key');

        if ($action === 0) {
            $signString = md5(
                $data['click_trans_id']
                . $data['service_id']
                . $secretKey
                . $data['merchant_trans_id']
                . $data['amount']
                . $data['action']
                . $data['sign_time']
            );
        } else {
            $signString = md5(
                $data['click_trans_id']
                . $data['service_id']
                . $secretKey
                . $data['merchant_trans_id']
                . ($data['merchant_prepare_id'] ?? '')
                . $data['amount']
                . $data['action']
                . $data['sign_time']
            );
        }

        return hash_equals($signString, $data['sign_string']);
    }

    private function clickError(
        string $clickTransId,
        string $merchantTransId,
        ?int $merchantPrepareId,
        int $error,
        string $errorNote
    ): JsonResponse {
        return response()->json([
            'click_trans_id'      => $clickTransId,
            'merchant_trans_id'   => $merchantTransId,
            'merchant_prepare_id' => $merchantPrepareId,
            'error'               => $error,
            'error_note'          => $errorNote,
        ]);
    }
}
