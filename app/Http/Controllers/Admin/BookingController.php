<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BookingExport;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'manager', 'reference', 'payments']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        // Filters
        if ($type = $request->input('booking_type')) {
            $query->where('booking_type', $type);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($managerId = $request->input('manager_id')) {
            $query->where('manager_id', $managerId);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();

        $managers = User::whereIn('role', ['admin', 'manager'])->orderBy('name')->get();

        // Summary stats
        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'today' => Booking::whereDate('created_at', today())->count(),
            'revenue' => Booking::where('status', 'paid')->sum('paid_amount'),
        ];

        return view('admin.bookings.index', compact('bookings', 'managers', 'stats'));
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'user',
            'manager',
            'reference',
            'passengers',
            'payments' => fn ($q) => $q->latest(),
            'promoCode',
        ]);

        $managers = User::whereIn('role', ['admin', 'manager'])->orderBy('name')->get();

        return view('admin.bookings.show', compact('booking', 'managers'));
    }

    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,confirmed,paid,cancelled,refunded,completed'],
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->input('status');

        // Build history entry
        $history = $booking->status_history ?? [];
        $history[] = [
            'from' => $oldStatus,
            'to' => $newStatus,
            'changed_by' => auth()->user()->name,
            'changed_at' => now()->toIso8601String(),
        ];

        $booking->update([
            'status' => $newStatus,
            'status_history' => $history,
        ]);

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'history' => $history,
        ]);
    }

    public function assignManager(Request $request, Booking $booking): JsonResponse
    {
        $request->validate([
            'manager_id' => ['nullable', 'exists:users,id'],
        ]);

        $booking->update([
            'manager_id' => $request->input('manager_id'),
        ]);

        $booking->load('manager');

        return response()->json([
            'success' => true,
            'manager' => $booking->manager ? [
                'id' => $booking->manager->id,
                'name' => $booking->manager->name,
            ] : null,
        ]);
    }

    public function updateNotes(Request $request, Booking $booking): JsonResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $booking->update([
            'notes' => $request->input('notes'),
        ]);

        return response()->json(['success' => true]);
    }

    public function export(Request $request)
    {
        return Excel::download(new BookingExport($request), 'bookings-' . now()->format('Y-m-d') . '.xlsx');
    }
}
