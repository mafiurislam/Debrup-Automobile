<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::orderBy('sort_order')->orderByDesc('id')->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_label' => ['nullable', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $imagePath = MediaStorage::storeImage($request->file('image'), 'gallery');

        Gallery::create([
            'title' => trim($validated['title']),
            'category_label' => ! empty($validated['category_label']) ? trim($validated['category_label']) : 'Showcase',
            'caption' => $validated['caption'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image added successfully!');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_label' => ['nullable', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $imagePath = $gallery->image;
        if ($request->hasFile('image')) {
            MediaStorage::deleteSafe($gallery->image);
            $imagePath = MediaStorage::storeImage($request->file('image'), 'gallery');
        }

        $gallery->update([
            'title' => trim($validated['title']),
            'category_label' => ! empty($validated['category_label']) ? trim($validated['category_label']) : 'Showcase',
            'caption' => $validated['caption'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery item updated successfully!');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        MediaStorage::deleteSafe($gallery->image);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image deleted.');
    }
}
