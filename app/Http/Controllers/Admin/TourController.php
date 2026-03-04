<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourRequest;
use App\Models\Country;
use App\Models\Tour;
use App\Models\TourDate;
use App\Models\TourImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tour::with(['country', 'translations', 'images']);

        // Search
        if ($search = $request->input('search')) {
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', $countryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($tourType = $request->input('tour_type')) {
            $query->where('tour_type', $tourType);
        }

        $tours = $query->latest()->paginate(20)->withQueryString();
        $countries = Country::orderBy('code')->get();

        return view('admin.tours.index', compact('tours', 'countries'));
    }

    public function create(): View
    {
        $countries = Country::orderBy('code')->get();

        return view('admin.tours.form', [
            'tour' => null,
            'countries' => $countries,
        ]);
    }

    public function store(TourRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $tour = Tour::create([
            'slug' => $data['slug'],
            'country_id' => $data['country_id'],
            'city_id' => $data['city_id'] ?? null,
            'tour_type' => $data['tour_type'],
            'meal_type' => $data['meal_type'],
            'stars' => $data['stars'],
            'price_from' => $data['price_from'],
            'price_to' => $data['price_to'] ?? null,
            'duration_nights' => $data['duration_nights'],
            'status' => $data['status'],
            'is_hot' => $data['is_hot'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->saveTranslations($tour, $data['translations']);
        $this->saveDates($tour, $data['dates'] ?? []);

        return redirect()->route('admin.tours.edit', $tour)
            ->with('success', 'Тур успешно создан.');
    }

    public function edit(Tour $tour): View
    {
        $tour->load(['translations', 'dates', 'images' => fn ($q) => $q->orderBy('sort_order')]);
        $countries = Country::orderBy('code')->get();

        return view('admin.tours.form', compact('tour', 'countries'));
    }

    public function update(TourRequest $request, Tour $tour): RedirectResponse
    {
        $data = $request->validated();

        $tour->update([
            'slug' => $data['slug'],
            'country_id' => $data['country_id'],
            'city_id' => $data['city_id'] ?? null,
            'tour_type' => $data['tour_type'],
            'meal_type' => $data['meal_type'],
            'stars' => $data['stars'],
            'price_from' => $data['price_from'],
            'price_to' => $data['price_to'] ?? null,
            'duration_nights' => $data['duration_nights'],
            'status' => $data['status'],
            'is_hot' => $data['is_hot'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        $this->saveTranslations($tour, $data['translations']);
        $this->saveDates($tour, $data['dates'] ?? []);

        return redirect()->route('admin.tours.edit', $tour)
            ->with('success', 'Тур успешно обновлён.');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        $tour->delete();

        return redirect()->route('admin.tours.index')
            ->with('success', 'Тур удалён.');
    }

    public function uploadImage(Request $request, Tour $tour): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('tours/' . $tour->id, 'public');

        $isMain = $tour->images()->count() === 0;

        $image = $tour->images()->create([
            'image_path' => $path,
            'alt_text' => $request->input('alt_text'),
            'is_main' => $isMain,
            'sort_order' => $tour->images()->max('sort_order') + 1,
        ]);

        return response()->json([
            'success' => true,
            'image' => $image,
            'url' => asset('storage/' . $path),
        ]);
    }

    public function deleteImage(Tour $tour, TourImage $image): JsonResponse
    {
        if ($image->tour_id !== $tour->id) {
            return response()->json(['success' => false], 403);
        }

        $wasMain = $image->is_main;
        $imagePath = $image->image_path;

        $image->delete();

        // If deleted image was main, make first remaining image main
        if ($wasMain) {
            $first = $tour->images()->orderBy('sort_order')->first();
            $first?->update(['is_main' => true]);
        }

        // Delete file from storage
        \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);

        return response()->json(['success' => true]);
    }

    public function setMainImage(Tour $tour, TourImage $image): JsonResponse
    {
        if ($image->tour_id !== $tour->id) {
            return response()->json(['success' => false], 403);
        }

        $tour->images()->update(['is_main' => false]);
        $image->update(['is_main' => true]);

        return response()->json(['success' => true]);
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:delete,activate,deactivate'],
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:tours,id'],
        ]);

        $tours = Tour::whereIn('id', $request->input('ids'));

        match ($request->input('action')) {
            'delete' => $tours->delete(),
            'activate' => $tours->update(['status' => 'active']),
            'deactivate' => $tours->update(['status' => 'inactive']),
        };

        return back()->with('success', 'Действие выполнено.');
    }

    private function saveTranslations(Tour $tour, array $translations): void
    {
        foreach ($translations as $locale => $fields) {
            if (empty($fields['title'])) {
                $tour->translations()->where('locale', $locale)->delete();
                continue;
            }

            $tour->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $fields['title'],
                    'description' => $fields['description'] ?? '',
                    'itinerary' => $fields['itinerary'] ?? null,
                    'included' => $fields['included'] ?? null,
                    'excluded' => $fields['excluded'] ?? null,
                ]
            );
        }
    }

    private function saveDates(Tour $tour, array $dates): void
    {
        $existingIds = $tour->dates()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($dates as $dateData) {
            if (!empty($dateData['id'])) {
                $tourDate = TourDate::find($dateData['id']);
                if ($tourDate && $tourDate->tour_id === $tour->id) {
                    $tourDate->update([
                        'departure_date' => $dateData['departure_date'],
                        'return_date' => $dateData['return_date'],
                        'departure_airport' => $dateData['departure_airport'],
                        'seats_total' => $dateData['seats_total'],
                        'seats_available' => $dateData['seats_available'],
                        'price' => $dateData['price'],
                        'is_active' => !empty($dateData['is_active']),
                    ]);
                    $keepIds[] = $tourDate->id;
                }
            } else {
                $new = $tour->dates()->create([
                    'departure_date' => $dateData['departure_date'],
                    'return_date' => $dateData['return_date'],
                    'departure_airport' => $dateData['departure_airport'],
                    'seats_total' => $dateData['seats_total'],
                    'seats_available' => $dateData['seats_available'],
                    'price' => $dateData['price'],
                    'is_active' => !empty($dateData['is_active']),
                ]);
                $keepIds[] = $new->id;
            }
        }

        // Delete removed dates
        $toDelete = array_diff($existingIds, $keepIds);
        if (!empty($toDelete)) {
            TourDate::whereIn('id', $toDelete)->delete();
        }
    }
}
