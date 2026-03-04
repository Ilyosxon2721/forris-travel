<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FlightRequest;
use App\Models\City;
use App\Models\Flight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightController extends Controller
{
    public function index(Request $request): View
    {
        $query = Flight::with(['originCity.country', 'destinationCity.country']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'like', "%{$search}%")
                  ->orWhere('airline_name', 'like', "%{$search}%");
            });
        }

        if ($originId = $request->input('origin_city_id')) {
            $query->where('origin_city_id', $originId);
        }

        if ($destId = $request->input('destination_city_id')) {
            $query->where('destination_city_id', $destId);
        }

        if ($class = $request->input('flight_class')) {
            $query->where('flight_class', $class);
        }

        if ($request->input('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        $flights = $query->latest('departure_at')->paginate(20)->withQueryString();
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.flights.index', compact('flights', 'cities'));
    }

    public function create(): View
    {
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.flights.form', [
            'flight' => null,
            'cities' => $cities,
        ]);
    }

    public function store(FlightRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Flight::create($data);

        return redirect()->route('admin.flights.index')
            ->with('success', 'Рейс успешно создан.');
    }

    public function edit(Flight $flight): View
    {
        $flight->load(['originCity.country', 'destinationCity.country']);
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.flights.form', compact('flight', 'cities'));
    }

    public function update(FlightRequest $request, Flight $flight): RedirectResponse
    {
        $data = $request->validated();

        $flight->update($data);

        return redirect()->route('admin.flights.edit', $flight)
            ->with('success', 'Рейс успешно обновлён.');
    }

    public function destroy(Flight $flight): RedirectResponse
    {
        $flight->delete();

        return redirect()->route('admin.flights.index')
            ->with('success', 'Рейс удалён.');
    }
}
