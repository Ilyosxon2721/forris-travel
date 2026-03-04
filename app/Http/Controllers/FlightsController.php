<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Flight::active()
            ->with(['originCity.country', 'destinationCity.country']);

        // Origin filter
        if ($origin = $request->input('origin')) {
            $query->whereHas('originCity', fn ($q) =>
                $q->where('airport_code', 'like', "%{$origin}%")
                  ->orWhere('name->ru', 'like', "%{$origin}%")
            );
        }

        // Destination filter
        if ($destination = $request->input('destination')) {
            $query->whereHas('destinationCity', fn ($q) =>
                $q->where('airport_code', 'like', "%{$destination}%")
                  ->orWhere('name->ru', 'like', "%{$destination}%")
            );
        }

        // Date filter
        if ($date = $request->input('date_from')) {
            $query->whereDate('departure_at', '>=', $date);
        } else {
            $query->where('departure_at', '>=', now());
        }

        // Class filter
        if ($class = $request->input('flight_class')) {
            $query->where('flight_class', $class);
        }

        // Direct only
        if ($request->boolean('direct')) {
            $query->where('stops', 0);
        }

        // Sort
        match ($request->input('sort', 'date')) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default      => $query->orderBy('departure_at'),
        };

        $flights = $query->paginate(15)->withQueryString();

        // Cities for autocomplete
        $cities = City::orderBy('airport_code')->get();

        return view('flights.index', compact('flights', 'cities'));
    }
}
