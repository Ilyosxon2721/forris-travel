<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Country;
use App\Models\Setting;
use App\Models\VisaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class StaticController extends Controller
{
    public function about(): View
    {
        return view('static.about');
    }

    public function contacts(): View
    {
        return view('static.contacts');
    }

    public function visa(): View
    {
        $countries = Country::where('visa_required', true)->orderBy('code')->get();

        return view('static.visa', compact('countries'));
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'phone'   => ['required', 'string', 'max:30'],
            'email'   => ['nullable', 'email', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Email to manager
        Mail::to(Setting::get('site_email', 'info@forristravel.uz'))
            ->queue(new ContactFormMail(array_merge(
                $request->only('name', 'phone', 'email', 'subject', 'message'),
            )));

        return back()->with('success', 'Спасибо! Мы свяжемся с вами в ближайшее время.');
    }

    public function visaSubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:150'],
            'phone'            => ['required', 'string', 'max:30'],
            'country_id'       => ['required', 'exists:countries,id'],
            'passengers_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'travel_date'      => ['nullable', 'date', 'after:today'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        VisaRequest::create([
            'full_name'   => $request->name,
            'phone'       => $request->phone,
            'country_id'  => $request->country_id,
            'travel_date' => $request->travel_date,
            'notes'       => ($request->passengers_count > 1
                ? "Кол-во человек: {$request->passengers_count}. " : '')
                . $request->notes,
            'status'      => 'new',
        ]);

        return back()->with('visa_success', 'Ваша заявка принята! Менеджер свяжется с вами в течение 30 минут.');
    }
}
