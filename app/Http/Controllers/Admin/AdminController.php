<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Tour;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $today = now()->startOfDay();
        $startOfMonth = now()->startOfMonth();
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();

        $bookingsToday = Booking::where('created_at', '>=', $today)->count();
        $bookingsYesterday = Booking::whereBetween('created_at', [
            $today->copy()->subDay(),
            $today,
        ])->count();

        $revenueMonth = Payment::where('status', 'success')
            ->where('created_at', '>=', $startOfMonth)
            ->sum('amount');

        $revenueLastMonth = Payment::where('status', 'success')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('amount');

        $activeTours = Tour::where('status', 'active')->count();

        $totalClients = User::where('role', 'client')->count();
        $newClientsMonth = User::where('role', 'client')
            ->where('created_at', '>=', $startOfMonth)
            ->count();

        $stats = [
            'bookings_today' => $bookingsToday,
            'bookings_change' => $bookingsYesterday > 0
                ? round(($bookingsToday - $bookingsYesterday) / $bookingsYesterday * 100)
                : 0,
            'revenue_month' => $revenueMonth,
            'revenue_change' => $revenueLastMonth > 0
                ? round(($revenueMonth - $revenueLastMonth) / $revenueLastMonth * 100)
                : 0,
            'active_tours' => $activeTours,
            'total_clients' => $totalClients,
            'clients_change' => $newClientsMonth,
        ];

        $latestBookings = Booking::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $latestPayments = Payment::with('booking')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestBookings', 'latestPayments'));
    }
}
