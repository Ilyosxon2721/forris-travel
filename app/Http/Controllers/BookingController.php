<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmedMail;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\PromoCode;
use App\Models\Tour;
use App\Models\TourDate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Step 1: Select date — shown on tour page, redirect here to confirm.
     * GET /booking/tour/{tour}?date_id=X
     */
    public function selectTour(Request $request, Tour $tour): View
    {
        $tour->load(['country', 'images', 'dates' => fn ($q) => $q->available()->upcoming()->orderBy('departure_date')]);

        $selectedDate = null;
        if ($request->date_id) {
            $selectedDate = $tour->dates->firstWhere('id', $request->date_id);
        }

        return view('booking.tour-select', compact('tour', 'selectedDate'));
    }

    /**
     * Step 2: Passengers form.
     * GET /booking/passengers?tour_id=X&date_id=X&adults=X
     */
    public function passengers(Request $request): View
    {
        $request->validate([
            'tour_id' => ['required', 'exists:tours,id'],
            'date_id' => ['required', 'exists:tour_dates,id'],
            'adults'  => ['required', 'integer', 'min:1', 'max:9'],
        ]);

        $tour = Tour::with('country')->findOrFail($request->tour_id);
        $date = TourDate::findOrFail($request->date_id);

        if ($date->seats_available < $request->adults) {
            return back()->withErrors(['adults' => 'Недостаточно мест на выбранную дату.']);
        }

        return view('booking.passengers', [
            'tour'   => $tour,
            'date'   => $date,
            'adults' => (int) $request->adults,
        ]);
    }

    /**
     * Step 3: Summary + promo code.
     * POST /booking/summary  (store passengers in session)
     */
    public function summary(Request $request): View|RedirectResponse
    {
        $request->validate([
            'tour_id'                    => ['required', 'exists:tours,id'],
            'date_id'                    => ['required', 'exists:tour_dates,id'],
            'passengers'                 => ['required', 'array', 'min:1', 'max:9'],
            'passengers.*.first_name'    => ['required', 'string', 'max:100'],
            'passengers.*.last_name'     => ['required', 'string', 'max:100'],
            'passengers.*.birth_date'    => ['required', 'date'],
            'passengers.*.passport_number' => ['required', 'string', 'max:50'],
            'passengers.*.passport_expiry' => ['required', 'date', 'after:today'],
            'passengers.*.nationality'   => ['nullable', 'string', 'max:100'],
        ]);

        $tour = Tour::with('country')->findOrFail($request->tour_id);
        $date = TourDate::findOrFail($request->date_id);

        $adults     = count($request->passengers);
        $totalPrice = $date->price * $adults;
        $discount   = 0;
        $promoCode  = null;

        // Store in session for confirm step
        session([
            'booking_data' => [
                'tour_id'    => $tour->id,
                'date_id'    => $date->id,
                'passengers' => $request->passengers,
                'adults'     => $adults,
            ],
        ]);

        return view('booking.summary', compact('tour', 'date', 'adults', 'totalPrice', 'discount', 'promoCode'));
    }

    /**
     * Apply promo code (AJAX).
     */
    public function applyPromo(Request $request): JsonResponse
    {
        $request->validate([
            'code'  => ['required', 'string'],
            'total' => ['required', 'numeric'],
        ]);

        $promo = PromoCode::where('code', strtoupper($request->code))
            ->where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where('valid_to', '>=', now())
            ->first();

        if (! $promo) {
            return response()->json(['error' => 'Промокод не найден или истёк.'], 422);
        }

        if ($promo->max_uses && $promo->used_count >= $promo->max_uses) {
            return response()->json(['error' => 'Промокод уже использован максимальное количество раз.'], 422);
        }

        $discount = $promo->discount_type === 'percent'
            ? round($request->total * $promo->discount_value / 100, 2)
            : min($promo->discount_value, $request->total);

        return response()->json([
            'discount'   => $discount,
            'final'      => round($request->total - $discount, 2),
            'promo_id'   => $promo->id,
            'label'      => $promo->discount_type === 'percent'
                ? "-{$promo->discount_value}%"
                : "-{$promo->discount_value} $",
        ]);
    }

    /**
     * Step 4: Confirm and create booking.
     * POST /booking/confirm
     */
    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'tour_id'       => ['required', 'exists:tours,id'],
            'date_id'       => ['required', 'exists:tour_dates,id'],
            'promo_code_id' => ['nullable', 'exists:promo_codes,id'],
        ]);

        $bookingData = session('booking_data');

        if (! $bookingData || $bookingData['tour_id'] != $request->tour_id) {
            return redirect()->route('tours.index')->withErrors(['session' => 'Сессия истекла. Начните заново.']);
        }

        $date       = TourDate::findOrFail($request->date_id);
        $adults     = count($bookingData['passengers']);
        $totalPrice = $date->price * $adults;
        $discount   = 0;
        $promoId    = null;

        // Apply promo if provided
        if ($request->promo_code_id) {
            $promo = PromoCode::find($request->promo_code_id);
            if ($promo && $promo->isValid()) {
                $discount = $promo->discount_type === 'percent'
                    ? round($totalPrice * $promo->discount_value / 100, 2)
                    : min($promo->discount_value, $totalPrice);
                $promoId = $promo->id;
                $promo->increment('used_count');
            }
        }

        $finalPrice = max(0, $totalPrice - $discount);

        DB::transaction(function () use ($request, $bookingData, $date, $adults, $totalPrice, $discount, $finalPrice, $promoId) {
            $booking = Booking::create([
                'user_id'         => Auth::id(),
                'booking_type'    => 'tour',
                'reference_id'    => $bookingData['tour_id'],
                'reference_type'  => Tour::class,
                'status'          => 'pending',
                'total_price'     => $finalPrice,
                'paid_amount'     => 0,
                'discount_amount' => $discount,
                'promo_code_id'   => $promoId,
            ]);

            // Decrement seats
            $date->decrement('seats_available', $adults);

            // Create passengers
            foreach ($bookingData['passengers'] as $i => $pax) {
                BookingPassenger::create([
                    'booking_id'       => $booking->id,
                    'first_name'       => $pax['first_name'],
                    'last_name'        => $pax['last_name'],
                    'birth_date'       => $pax['birth_date'],
                    'passport_number'  => $pax['passport_number'],
                    'passport_expiry'  => $pax['passport_expiry'],
                    'nationality'      => $pax['nationality'] ?? null,
                    'is_lead'          => $i === 0,
                ]);
            }

            session()->forget('booking_data');
            session(['last_booking_id' => $booking->id]);
        });

        $bookingId = session('last_booking_id');
        $createdBooking = Booking::with(['passengers'])->find($bookingId);

        // Send confirmation email (Этап 7)
        if ($createdBooking?->user?->email) {
            Mail::to($createdBooking->user->email)
                ->queue(new BookingConfirmedMail($createdBooking));
        }

        return redirect()->route('booking.success', $bookingId);
    }

    /**
     * Success page.
     */
    public function success(Booking $booking): View
    {
        // Only owner can see their success page
        abort_if($booking->user_id !== Auth::id(), 403);

        $booking->load(['passengers', 'reference']);

        return view('booking.success', compact('booking'));
    }
}
