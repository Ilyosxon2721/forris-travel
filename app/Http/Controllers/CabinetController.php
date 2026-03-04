<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CabinetController extends Controller
{
    /**
     * Dashboard — bookings summary.
     */
    public function index(): View
    {
        $user = Auth::user();

        $bookings = Booking::where('user_id', $user->id)
            ->with('passengers')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $stats = [
            'total'   => Booking::where('user_id', $user->id)->count(),
            'active'  => Booking::where('user_id', $user->id)->whereIn('status', ['pending', 'confirmed', 'paid'])->count(),
            'spent'   => Booking::where('user_id', $user->id)->where('status', 'paid')->sum('total_price'),
        ];

        return view('cabinet.index', compact('bookings', 'stats'));
    }

    /**
     * Bookings list with pagination.
     */
    public function bookings(Request $request): View
    {
        $query = Booking::where('user_id', Auth::id())
            ->with('passengers')
            ->orderByDesc('created_at');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('cabinet.bookings', compact('bookings'));
    }

    /**
     * Single booking detail.
     */
    public function bookingShow(Booking $booking): View
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        $booking->load(['passengers', 'payments', 'promoCode']);

        return view('cabinet.booking-show', compact('booking'));
    }

    /**
     * Profile form.
     */
    public function profile(): View
    {
        return view('cabinet.profile', ['user' => Auth::user()]);
    }

    /**
     * Update profile.
     */
    public function profileUpdate(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'name'  => ['required', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:200', 'unique:users,email,' . $user->id],
        ]);

        $user->update($request->only('name', 'phone', 'email'));

        return back()->with('success', 'Профиль обновлён.');
    }

    /**
     * Change password.
     */
    public function passwordUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Текущий пароль неверен.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Пароль успешно изменён.');
    }
}
