<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Country;
use App\Models\Flight;
use App\Models\Hotel;
use App\Models\Tour;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredTours = Tour::active()->featured()
            ->with(['country', 'translations', 'images'])
            ->limit(6)->get();

        $hotTours = Tour::active()->hot()
            ->with(['country', 'translations', 'images'])
            ->limit(3)->get();

        $popularDestinations = Country::withCount(['tours' => fn ($q) => $q->where('status', 'active')])
            ->having('tours_count', '>', 0)
            ->orderByDesc('tours_count')
            ->limit(5)->get();

        $popularHotels = Hotel::active()->featured()
            ->with(['city.country', 'translations', 'images'])
            ->limit(4)->get();

        $recentFlights = Flight::active()->upcoming()
            ->with(['originCity', 'destinationCity'])
            ->orderBy('departure_at')
            ->limit(4)->get();

        $recentPosts = BlogPost::published()
            ->with(['author', 'translations'])
            ->latest('published_at')
            ->limit(3)->get();

        return view('home.index', compact(
            'featuredTours',
            'hotTours',
            'popularDestinations',
            'popularHotels',
            'recentFlights',
            'recentPosts',
        ));
    }
}
