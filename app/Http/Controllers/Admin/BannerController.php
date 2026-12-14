<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:350'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'primary_button_text' => ['nullable', 'string', 'max:60'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:60'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $imagePath = MediaStorage::storeImage($request->file('image'), 'banners');

        Banner::create([
            'title' => trim($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'primary_button_text' => ! empty($validated['primary_button_text']) ? $validated['primary_button_text'] : 'Explore Products',
            'primary_button_url' => ! empty($validated['primary_button_url']) ? $validated['primary_button_url'] : '/products',
            'secondary_button_text' => ! empty($validated['secondary_button_text']) ? $validated['secondary_button_text'] : 'Contact Us',
            'secondary_button_url' => ! empty($validated['secondary_button_url']) ? $validated['secondary_button_url'] : '/contact',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Hero banner slide added successfully!');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:350'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'primary_button_text' => ['nullable', 'string', 'max:60'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:60'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            MediaStorage::deleteSafe($banner->image);
            $imagePath = MediaStorage::storeImage($request->file('image'), 'banners');
        }

        $banner->update([
            'title' => trim($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'primary_button_text' => ! empty($validated['primary_button_text']) ? $validated['primary_button_text'] : null,
            'primary_button_url' => ! empty($validated['primary_button_url']) ? $validated['primary_button_url'] : null,
            'secondary_button_text' => ! empty($validated['secondary_button_text']) ? $validated['secondary_button_text'] : null,
            'secondary_button_url' => ! empty($validated['secondary_button_url']) ? $validated['secondary_button_url'] : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Hero banner slide updated!');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        MediaStorage::deleteSafe($banner->image);
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner slide deleted.');
    }
}
