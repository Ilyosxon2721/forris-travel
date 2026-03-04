<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HotelRequest;
use App\Models\City;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\HotelRoom;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Hotel::with(['city.country', 'translations', 'images']);

        if ($search = $request->input('search')) {
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($cityId = $request->input('city_id')) {
            $query->where('city_id', $cityId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($stars = $request->input('stars')) {
            $query->where('stars', $stars);
        }

        $hotels = $query->latest()->paginate(20)->withQueryString();
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.hotels.index', compact('hotels', 'cities'));
    }

    public function create(): View
    {
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.hotels.form', [
            'hotel' => null,
            'cities' => $cities,
        ]);
    }

    public function store(HotelRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $hotel = Hotel::create([
            'slug' => $data['slug'],
            'city_id' => $data['city_id'],
            'address' => $data['address'] ?? null,
            'stars' => $data['stars'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'is_featured' => $data['is_featured'],
            'status' => $data['status'],
        ]);

        $this->saveTranslations($hotel, $data['translations']);
        $this->saveRooms($hotel, $data['rooms'] ?? []);

        return redirect()->route('admin.hotels.edit', $hotel)
            ->with('success', 'Отель успешно создан.');
    }

    public function edit(Hotel $hotel): View
    {
        $hotel->load(['translations', 'rooms', 'images' => fn ($q) => $q->orderBy('sort_order')]);
        $cities = City::with('country')->orderBy('airport_code')->get();

        return view('admin.hotels.form', compact('hotel', 'cities'));
    }

    public function update(HotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $data = $request->validated();

        $hotel->update([
            'slug' => $data['slug'],
            'city_id' => $data['city_id'],
            'address' => $data['address'] ?? null,
            'stars' => $data['stars'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'is_featured' => $data['is_featured'],
            'status' => $data['status'],
        ]);

        $this->saveTranslations($hotel, $data['translations']);
        $this->saveRooms($hotel, $data['rooms'] ?? []);

        return redirect()->route('admin.hotels.edit', $hotel)
            ->with('success', 'Отель успешно обновлён.');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        // Delete images from storage
        foreach ($hotel->images as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Отель удалён.');
    }

    public function uploadImage(Request $request, Hotel $hotel): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('hotels/' . $hotel->id, 'public');

        $isMain = $hotel->images()->count() === 0;

        $image = $hotel->images()->create([
            'image_path' => $path,
            'is_main' => $isMain,
            'sort_order' => $hotel->images()->max('sort_order') + 1,
        ]);

        return response()->json([
            'success' => true,
            'image' => $image,
            'url' => asset('storage/' . $path),
        ]);
    }

    public function deleteImage(Hotel $hotel, HotelImage $image): JsonResponse
    {
        if ($image->hotel_id !== $hotel->id) {
            return response()->json(['success' => false], 403);
        }

        $wasMain = $image->is_main;
        $imagePath = $image->image_path;

        $image->delete();

        if ($wasMain) {
            $first = $hotel->images()->orderBy('sort_order')->first();
            $first?->update(['is_main' => true]);
        }

        \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);

        return response()->json(['success' => true]);
    }

    public function setMainImage(Hotel $hotel, HotelImage $image): JsonResponse
    {
        if ($image->hotel_id !== $hotel->id) {
            return response()->json(['success' => false], 403);
        }

        $hotel->images()->update(['is_main' => false]);
        $image->update(['is_main' => true]);

        return response()->json(['success' => true]);
    }

    private function saveTranslations(Hotel $hotel, array $translations): void
    {
        foreach ($translations as $locale => $fields) {
            if (empty($fields['name'])) {
                $hotel->translations()->where('locale', $locale)->delete();
                continue;
            }

            $hotel->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $fields['name'],
                    'description' => $fields['description'] ?? '',
                ]
            );
        }
    }

    private function saveRooms(Hotel $hotel, array $rooms): void
    {
        $existingIds = $hotel->rooms()->pluck('id')->toArray();
        $keepIds = [];

        foreach ($rooms as $roomData) {
            $amenities = null;
            if (!empty($roomData['amenities'])) {
                $amenities = array_map('trim', explode(',', $roomData['amenities']));
            }

            if (!empty($roomData['id'])) {
                $room = HotelRoom::find($roomData['id']);
                if ($room && $room->hotel_id === $hotel->id) {
                    $room->update([
                        'room_type' => $roomData['room_type'],
                        'price_per_night' => $roomData['price_per_night'],
                        'capacity' => $roomData['capacity'],
                        'amenities' => $amenities,
                        'is_available' => !empty($roomData['is_available']),
                    ]);
                    $keepIds[] = $room->id;
                }
            } else {
                $new = $hotel->rooms()->create([
                    'room_type' => $roomData['room_type'],
                    'price_per_night' => $roomData['price_per_night'],
                    'capacity' => $roomData['capacity'],
                    'amenities' => $amenities,
                    'is_available' => !empty($roomData['is_available']),
                ]);
                $keepIds[] = $new->id;
            }
        }

        $toDelete = array_diff($existingIds, $keepIds);
        if (!empty($toDelete)) {
            HotelRoom::whereIn('id', $toDelete)->delete();
        }
    }
}
