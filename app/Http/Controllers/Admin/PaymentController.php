<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['booking.user'])
            ->orderByDesc('created_at');

        if ($request->method) {
            $query->where('method', $request->method);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('booking', fn ($q) =>
                $q->where('booking_number', 'like', '%' . $request->search . '%')
            );
        }

        $payments = $query->paginate(25)->withQueryString();

        $stats = [
            'total_success' => Payment::where('status', 'success')->sum('amount'),
            'today_success' => Payment::where('status', 'success')->whereDate('paid_at', today())->sum('amount'),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'click_sum'     => Payment::where('method', 'click')->where('status', 'success')->sum('amount'),
            'payme_sum'     => Payment::where('method', 'payme')->where('status', 'success')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }
}
