<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(Request $request): View
    {
        $query = PromoCode::query();

        if ($search = $request->input('search')) {
            $query->where('code', 'like', "%{$search}%");
        }

        if ($request->input('active') === '1') {
            $query->active();
        } elseif ($request->input('active') === '0') {
            $query->where('is_active', false);
        }

        $promos = $query->latest()->paginate(20)->withQueryString();

        return view('admin.promo.index', compact('promos'));
    }

    public function create(): View
    {
        return view('admin.promo.form', ['promo' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code'              => ['required', 'string', 'max:50', 'unique:promo_codes,code'],
            'discount_type'     => ['required', 'in:percent,fixed'],
            'discount_value'    => ['required', 'numeric', 'min:0'],
            'min_order_amount'  => ['nullable', 'numeric', 'min:0'],
            'max_uses'          => ['nullable', 'integer', 'min:1'],
            'valid_from'        => ['required', 'date'],
            'valid_to'          => ['required', 'date', 'after:valid_from'],
            'is_active'         => ['boolean'],
        ]);

        PromoCode::create([
            'code'             => strtoupper($data['code']),
            'discount_type'    => $data['discount_type'],
            'discount_value'   => $data['discount_value'],
            'min_order_amount' => $data['min_order_amount'] ?? 0,
            'max_uses'         => $data['max_uses'] ?? null,
            'valid_from'       => $data['valid_from'],
            'valid_to'         => $data['valid_to'],
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Промокод создан.');
    }

    public function edit(PromoCode $promo): View
    {
        return view('admin.promo.form', compact('promo'));
    }

    public function update(Request $request, PromoCode $promo): RedirectResponse
    {
        $data = $request->validate([
            'code'             => ['required', 'string', 'max:50', 'unique:promo_codes,code,' . $promo->id],
            'discount_type'    => ['required', 'in:percent,fixed'],
            'discount_value'   => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_uses'         => ['nullable', 'integer', 'min:1'],
            'valid_from'       => ['required', 'date'],
            'valid_to'         => ['required', 'date', 'after:valid_from'],
            'is_active'        => ['boolean'],
        ]);

        $promo->update([
            'code'             => strtoupper($data['code']),
            'discount_type'    => $data['discount_type'],
            'discount_value'   => $data['discount_value'],
            'min_order_amount' => $data['min_order_amount'] ?? 0,
            'max_uses'         => $data['max_uses'] ?? null,
            'valid_from'       => $data['valid_from'],
            'valid_to'         => $data['valid_to'],
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Промокод обновлён.');
    }

    public function destroy(PromoCode $promo): RedirectResponse
    {
        $promo->delete();

        return redirect()->route('admin.promo.index')
            ->with('success', 'Промокод удалён.');
    }

    public function toggle(PromoCode $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('success', 'Статус промокода изменён.');
    }
}
