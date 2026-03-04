<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'subtitle'   => ['nullable', 'string', 'max:500'],
            'link'       => ['nullable', 'url', 'max:500'],
            'page'       => ['required', 'string', 'max:50'],
            'sort_order' => ['integer', 'min:0'],
            'is_active'  => ['boolean'],
            'image'      => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title'      => $data['title'],
            'subtitle'   => $data['subtitle'] ?? null,
            'image_path' => $path,
            'link'       => $data['link'] ?? null,
            'page'       => $data['page'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер создан.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'subtitle'   => ['nullable', 'string', 'max:500'],
            'link'       => ['nullable', 'url', 'max:500'],
            'page'       => ['required', 'string', 'max:50'],
            'sort_order' => ['integer', 'min:0'],
            'is_active'  => ['boolean'],
            'image'      => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = [
            'title'      => $data['title'],
            'subtitle'   => $data['subtitle'] ?? null,
            'link'       => $data['link'] ?? null,
            'page'       => $data['page'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($banner->image_path);
            $updateData['image_path'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($updateData);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер обновлён.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Storage::disk('public')->delete($banner->image_path);
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер удалён.');
    }

    public function reorder(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'items'    => ['required', 'array'],
            'items.*'  => ['integer', 'exists:banners,id'],
        ]);

        foreach ($request->input('items') as $order => $id) {
            Banner::where('id', $id)->update(['sort_order' => $order]);
        }

        return response()->json(['success' => true]);
    }
}
