<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\User;
use App\Models\VisaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisaController extends Controller
{
    public function index(Request $request): View
    {
        $query = VisaRequest::with(['user', 'country', 'manager']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', $countryId);
        }

        $requests = $query->latest()->paginate(20)->withQueryString();
        $countries = Country::orderBy('code')->get();

        return view('admin.visa.index', compact('requests', 'countries'));
    }

    public function show(VisaRequest $visa): View
    {
        $visa->load(['user', 'country', 'manager']);
        $managers = User::whereIn('role', ['admin', 'manager'])->orderBy('name')->get();

        return view('admin.visa.show', compact('visa', 'managers'));
    }

    public function updateStatus(Request $request, VisaRequest $visa): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:new,processing,approved,rejected'],
        ]);

        $visa->update(['status' => $request->input('status')]);

        return back()->with('success', 'Статус заявки обновлён.');
    }

    public function updateNotes(Request $request, VisaRequest $visa): RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $visa->update(['notes' => $request->input('notes')]);

        return back()->with('success', 'Заметки сохранены.');
    }

    public function assignManager(Request $request, VisaRequest $visa): RedirectResponse
    {
        $request->validate([
            'manager_id' => ['nullable', 'exists:users,id'],
        ]);

        $visa->update(['manager_id' => $request->input('manager_id')]);

        return back()->with('success', 'Менеджер назначен.');
    }

    public function destroy(VisaRequest $visa): RedirectResponse
    {
        $visa->delete();

        return redirect()->route('admin.visa.index')
            ->with('success', 'Заявка удалена.');
    }
}
