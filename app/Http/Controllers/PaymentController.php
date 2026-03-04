<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Redirect to Click checkout.
     * GET /payment/click/{booking}
     */
    public function clickRedirect(Booking $booking): RedirectResponse
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->remainingAmount() <= 0, 400, 'Already paid.');

        $amountUzs = (int) round($booking->remainingAmount() * config('payment.usd_to_uzs_rate'));

        // Create pending payment record
        $payment = Payment::create([
            'booking_id'    => $booking->id,
            'amount'        => $booking->remainingAmount(),
            'method'        => 'click',
            'status'        => 'pending',
        ]);

        $params = http_build_query([
            'service_id'        => config('payment.click.service_id'),
            'merchant_id'       => config('payment.click.merchant_id'),
            'amount'            => $amountUzs / 100, // Click expects amount in sum (not tiyin)
            'transaction_param' => $booking->id,
            'merchant_trans_id' => $payment->id,
            'return_url'        => config('payment.click.return_url') . '?booking=' . $booking->id,
        ]);

        $checkoutUrl = config('payment.click.checkout_url') . '?' . $params;

        // Store payment URL
        $payment->update(['payment_url' => $checkoutUrl]);

        return redirect($checkoutUrl);
    }

    /**
     * Redirect to Payme checkout.
     * GET /payment/payme/{booking}
     */
    public function paymeRedirect(Booking $booking): RedirectResponse
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if($booking->remainingAmount() <= 0, 400, 'Already paid.');

        $amountTiyin = (int) round($booking->remainingAmount() * config('payment.usd_to_uzs_rate') * 100);

        // Create pending payment record
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount'     => $booking->remainingAmount(),
            'method'     => 'payme',
            'status'     => 'pending',
        ]);

        // Payme checkout URL: base64(m=MERCHANT_ID;ac.booking_id=BOOKING_ID;a=AMOUNT_TIYIN;l=ru)
        $encoded = base64_encode(implode(';', [
            'm='  . config('payment.payme.merchant_id'),
            'ac.booking_id=' . $booking->id,
            'ac.payment_id=' . $payment->id,
            'a='  . $amountTiyin,
            'l=ru',
        ]));

        $checkoutUrl = config('payment.payme.checkout_url') . '/' . $encoded;

        $payment->update(['payment_url' => $checkoutUrl]);

        return redirect($checkoutUrl);
    }

    /**
     * Return URL after Click/Payme redirect.
     * GET /payment/return
     */
    public function returnPage(Request $request): View
    {
        $booking = null;

        if ($request->booking) {
            $booking = Booking::where('id', $request->booking)
                ->where('user_id', Auth::id())
                ->with('payments')
                ->first();
        }

        return view('payment.return', compact('booking'));
    }
}
