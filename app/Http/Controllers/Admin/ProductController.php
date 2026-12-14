<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images'])->withCount('images');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhere('short_description', 'like', '%' . $search . '%');
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:80'],
            'vehicle_compatibility' => ['nullable', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:600'],
            'details' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'status' => ['required', 'in:active,inactive'],
            'is_featured' => ['nullable', 'boolean'],
            'is_popular' => ['nullable', 'boolean'],
            'featured_index' => ['nullable', 'integer', 'min:0'],
            'images' => ['required', 'array', 'min:5'],
            'images.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ], [
            'images.required' => 'Please upload at least 5 product images.',
            'images.min' => 'A minimum of 5 images is strictly required for each new product.',
            'images.*.image' => 'All uploaded files must be valid images.',
            'images.*.mimes' => 'Only JPG, JPEG, PNG, and WEBP image formats are allowed.',
            'images.*.max' => 'Each product image must not exceed 5 MB.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => trim($validated['name']),
                'slug' => Product::generateUniqueSlug($validated['name']),
                'sku' => ! empty($validated['sku']) ? trim($validated['sku']) : null,
                'vehicle_compatibility' => ! empty($validated['vehicle_compatibility']) ? trim($validated['vehicle_compatibility']) : null,
                'short_description' => trim($validated['short_description']),
                'details' => trim($validated['details']),
                'price' => $validated['price'],
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'is_popular' => $request->boolean('is_popular'),
            ]);

            $files = $request->file('images', []);
            $featuredIndex = (int) $request->input('featured_index', 0);
            if ($featuredIndex < 0 || $featuredIndex >= count($files)) {
                $featuredIndex = 0;
            }

            foreach ($files as $idx => $file) {
                $path = MediaStorage::storeImage($file, 'products');
                $isFeatured = ($idx === $featuredIndex);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_featured' => $isFeatured,
                    'sort_order' => $idx + 1,
                ]);

                if ($isFeatured) {
                    $product->updateQuietly(['featured_image' => $path]);
                }
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully with all images stored!');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:80'],
            'vehicle_compatibility' => ['nullable', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:600'],
            'details' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'status' => ['required', 'in:active,inactive'],
            'is_featured' => ['nullable', 'boolean'],
            'is_popular' => ['nullable', 'boolean'],
            'featured_image_id' => ['nullable', 'integer'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'replace_images' => ['nullable', 'array'],
            'replace_images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'new_images' => ['nullable', 'array'],
            'new_images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $existingCount = $product->images()->count();
        $deleteIds = collect($request->input('delete_images', []))->map(fn ($id) => (int) $id)->unique();
        $validDeleteCount = $product->images()->whereIn('id', $deleteIds)->count();
        $newUploadCount = count($request->file('new_images', []));
        $resultingCount = $existingCount - $validDeleteCount + $newUploadCount;

        if ($resultingCount < 5) {
            return back()
                ->withInput()
                ->withErrors(['new_images' => "Each product must retain at least 5 images. Your changes would leave {$resultingCount} image(s). Upload replacement images or uncheck removals."]);
        }

        DB::transaction(function () use ($request, $validated, $product, $deleteIds) {
            $newSlug = $product->name !== trim($validated['name'])
                ? Product::generateUniqueSlug($validated['name'], $product->id)
                : $product->slug;

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => trim($validated['name']),
                'slug' => $newSlug,
                'sku' => ! empty($validated['sku']) ? trim($validated['sku']) : null,
                'vehicle_compatibility' => ! empty($validated['vehicle_compatibility']) ? trim($validated['vehicle_compatibility']) : null,
                'short_description' => trim($validated['short_description']),
                'details' => trim($validated['details']),
                'price' => $validated['price'],
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'is_popular' => $request->boolean('is_popular'),
            ]);

            // Replace specific images
            foreach ($request->file('replace_images', []) as $imageId => $file) {
                $img = $product->images()->find($imageId);
                if ($img && ! $deleteIds->contains($img->id)) {
                    $oldPath = $img->image_path;
                    $newPath = MediaStorage::storeImage($file, 'products');
                    $img->update(['image_path' => $newPath]);
                    MediaStorage::deleteSafe($oldPath);
                }
            }

            // Delete unchecked/marked images
            if ($deleteIds->isNotEmpty()) {
                $toDelete = $product->images()->whereIn('id', $deleteIds)->get();
                foreach ($toDelete as $img) {
                    MediaStorage::deleteSafe($img->image_path);
                    $img->delete();
                }
            }

            // Append newly uploaded images
            $maxSort = (int) $product->images()->max('sort_order');
            foreach ($request->file('new_images', []) as $file) {
                $path = MediaStorage::storeImage($file, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_featured' => false,
                    'sort_order' => ++$maxSort,
                ]);
            }

            // Set chosen featured image
            if ($featuredId = (int) $request->input('featured_image_id')) {
                $chosen = $product->images()->find($featuredId);
                if ($chosen) {
                    $product->images()->update(['is_featured' => false]);
                    $chosen->update(['is_featured' => true]);
                }
            }

            $product->syncFeaturedImage();
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $img) {
            MediaStorage::deleteSafe($img->image_path);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product and its uploaded images were deleted.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update([
            'status' => $product->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Product status updated to ' . strtoupper($product->status) . '.');
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update([
            'is_featured' => ! $product->is_featured,
        ]);

        return back()->with('success', 'Product featured badge updated.');
    }
}
