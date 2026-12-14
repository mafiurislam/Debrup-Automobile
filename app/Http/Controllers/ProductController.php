<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->with(['category', 'images']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('short_description', 'like', '%' . $search . '%')
                    ->orWhere('details', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhere('vehicle_compatibility', 'like', '%' . $search . '%');
            });
        }

        if ($maker = trim((string) $request->input('maker'))) {
            $query->where(function ($q) use ($maker) {
                $q->where('vehicle_compatibility', 'like', '%' . $maker . '%')
                    ->orWhere('name', 'like', '%' . $maker . '%')
                    ->orWhere('short_description', 'like', '%' . $maker . '%')
                    ->orWhere('details', 'like', '%' . $maker . '%');
            });
        }

        if ($vehicleType = strtolower(trim((string) $request->input('vehicle_type')))) {
            $typeKeywords = match ($vehicleType) {
                'car' => ['Car', 'SUV', 'Sedan', 'Compact', 'Maruti', 'Hyundai', 'Honda', 'Toyota'],
                'bus' => ['Bus', 'Coach', 'B7R', 'B9R', 'B11R', 'Luxury Coach'],
                'truck' => ['Truck', 'Tipper', 'Commercial', 'FH', 'FM', 'FMX', 'Axle', 'Heavy Diesel', 'Fleet'],
                default => [],
            };

            if (! empty($typeKeywords)) {
                $query->where(function ($q) use ($typeKeywords) {
                    foreach ($typeKeywords as $kw) {
                        $q->orWhere('vehicle_compatibility', 'like', '%' . $kw . '%')
                            ->orWhere('name', 'like', '%' . $kw . '%')
                            ->orWhere('short_description', 'like', '%' . $kw . '%');
                    }
                });
            }
        }

        $activeCategory = null;
        if ($categorySlug = $request->input('category')) {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderByDesc('is_popular')->orderByDesc('views_count'),
            default => $query->latest(),
        };

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::active()->withCount('activeProducts')->get();

        return view('frontend.products.index', compact(
            'products',
            'categories',
            'activeCategory',
            'sort'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('views_count');

        $relatedProducts = Product::active()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        $moreProducts = Product::active()
            ->with(['category', 'images'])
            ->where('id', '!=', $product->id)
            ->whereNotIn('id', $relatedProducts->pluck('id'))
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('frontend.products.show', compact(
            'product',
            'relatedProducts',
            'moreProducts'
        ));
    }
}
