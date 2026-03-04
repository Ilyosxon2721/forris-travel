<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($request->input('active') === '1') {
            $query->where('is_active', true);
        } elseif ($request->input('active') === '0') {
            $query->where('is_active', false);
        }

        $users = $query->withCount('bookings')->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $bookings = $user->bookings()->with('payment')->latest()->limit(10)->get();

        return view('admin.users.show', compact('user', 'bookings'));
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя заблокировать самого себя.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'активирован' : 'заблокирован';

        return back()->with('success', "Пользователь {$status}.");
    }

    public function changeRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя изменить свою роль.');
        }

        $request->validate([
            'role' => ['required', 'in:client,manager,admin'],
        ]);

        $user->update(['role' => $request->input('role')]);

        return back()->with('success', 'Роль пользователя обновлена.');
    }
}
