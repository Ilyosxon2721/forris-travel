<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Hotel::active()
            ->with(['city.country', 'translations', 'images'])
            ->withMin('rooms', 'price_per_night');

        // Search by name
        if ($search = $request->input('search')) {
            $query->whereHas('translations', fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
            )->orWhereHas('city', fn ($q) =>
                $q->where('name->ru', 'like', "%{$search}%")
            );
        }

        // Country filter
        if ($country = $request->input('country')) {
            $query->whereHas('city.country', fn ($q) =>
                $q->where('code', $country)
            );
        }

        // Stars filter
        if ($stars = $request->input('stars')) {
            $query->where('stars', $stars);
        }

        // Price max
        if ($priceMax = $request->input('price_max')) {
            $query->whereHas('rooms', fn ($q) =>
                $q->where('price_per_night', '<=', $priceMax)
            );
        }

        // Sort
        match ($request->input('sort', 'rating')) {
            'price_asc'  => $query->orderBy('rooms_min_price_per_night'),
            'price_desc' => $query->orderByDesc('rooms_min_price_per_night'),
            'stars'      => $query->orderByDesc('stars'),
            default      => $query->orderByDesc('rating')->orderByDesc('is_featured'),
        };

        $hotels = $query->paginate(12)->withQueryString();

        $countries = Country::whereHas('cities.hotels', fn ($q) => $q->where('status', 'active'))
            ->orderBy('code')->get();

        return view('hotels.index', compact('hotels', 'countries'));
    }

    public function show(string $slug): View
    {
        $hotel = Hotel::active()
            ->where('slug', $slug)
            ->with([
                'city.country',
                'translations',
                'images'  => fn ($q) => $q->orderBy('sort_order'),
                'rooms',
                'reviews' => fn ($q) => $q->where('is_approved', true)->latest()->limit(6),
            ])
            ->firstOrFail();

        $hotel->increment('views');

        // Related hotels (same city)
        $related = Hotel::active()
            ->where('city_id', $hotel->city_id)
            ->where('id', '!=', $hotel->id)
            ->with(['city', 'translations', 'images'])
            ->limit(3)->get();

        return view('hotels.show', compact('hotel', 'related'));
    }
}
