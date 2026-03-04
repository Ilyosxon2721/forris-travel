<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Tour;
use App\Models\TourDate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToursController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tour::active()
            ->with(['country', 'translations', 'images'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        // Search by title (translation)
        if ($search = $request->input('search')) {
            $query->whereHas('translations', fn ($q) =>
                $q->where('title', 'like', "%{$search}%")
            );
        }

        // Filter by country
        if ($countryCode = $request->input('country')) {
            $query->whereHas('country', fn ($q) =>
                $q->where('code', $countryCode)
            );
        }

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where('tour_type', $type);
        }

        // Filter by nights
        if ($nights = $request->input('nights')) {
            $query->where('duration_nights', $nights);
        }

        // Filter by meal
        if ($meal = $request->input('meal')) {
            $query->where('meal_type', $meal);
        }

        // Price range
        if ($priceMin = $request->input('price_min')) {
            $query->where('price_from', '>=', $priceMin);
        }
        if ($priceMax = $request->input('price_max')) {
            $query->where('price_from', '<=', $priceMax);
        }

        // Stars
        if ($stars = $request->input('stars')) {
            $query->where('stars', $stars);
        }

        // Hot / featured
        if ($request->boolean('hot')) {
            $query->hot();
        }

        // Sort
        match ($request->input('sort', 'popular')) {
            'price_asc'  => $query->orderBy('price_from'),
            'price_desc' => $query->orderByDesc('price_from'),
            'rating'     => $query->orderByDesc('reviews_avg_rating'),
            default      => $query->orderByDesc('is_featured')->orderByDesc('is_hot')->orderBy('sort_order'),
        };

        $tours = $query->paginate(12)->withQueryString();

        $countries = Country::whereHas('tours', fn ($q) => $q->where('status', 'active'))
            ->orderBy('code')->get();

        $tourTypes = [
            'beach'      => 'Пляжный',
            'excursion'  => 'Экскурсионный',
            'ski'        => 'Горнолыжный',
            'medical'    => 'Медицинский',
            'adventure'  => 'Приключения',
            'honeymoon'  => 'Свадебный',
        ];

        $mealTypes = [
            'ai' => 'All Inclusive', 'uai' => 'Ultra All Inclusive',
            'bb' => 'Завтрак (BB)', 'hb' => 'Полупансион (HB)',
            'fb' => 'Полный пансион (FB)', 'ro' => 'Без питания (RO)',
        ];

        return view('tours.index', compact(
            'tours', 'countries', 'tourTypes', 'mealTypes'
        ));
    }

    public function show(string $slug): View
    {
        $tour = Tour::active()
            ->where('slug', $slug)
            ->with([
                'country',
                'city',
                'translations',
                'images'   => fn ($q) => $q->orderBy('sort_order'),
                'dates'    => fn ($q) => $q->where('is_active', true)->where('departure_date', '>=', now())->orderBy('departure_date'),
                'reviews'  => fn ($q) => $q->where('is_approved', true)->latest()->limit(5),
            ])
            ->firstOrFail();

        // Increment views
        $tour->increment('views');

        // Related tours (same country, different slug)
        $related = Tour::active()
            ->where('country_id', $tour->country_id)
            ->where('id', '!=', $tour->id)
            ->with(['country', 'translations', 'images'])
            ->limit(3)->get();

        return view('tours.show', compact('tour', 'related'));
    }
}
