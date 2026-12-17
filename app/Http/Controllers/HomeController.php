<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::active()->get();

        $categories = Category::active()
            ->withCount('activeProducts')
            ->get();

        $featuredProducts = Product::active()
            ->featured()
            ->with(['category', 'images', 'videos'])
            ->latest()
            ->take(8)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()
                ->with(['category', 'images', 'videos'])
                ->latest()
                ->take(8)
                ->get();
        }

        $latestProducts = Product::active()
            ->with(['category', 'images', 'videos'])
            ->latest()
            ->take(8)
            ->get();

        $popularProducts = Product::active()
            ->popular()
            ->with(['category', 'images', 'videos'])
            ->orderByDesc('views_count')
            ->take(8)
            ->get();

        if ($popularProducts->isEmpty()) {
            $popularProducts = Product::active()
                ->with(['category', 'images', 'videos'])
                ->orderByDesc('views_count')
                ->take(8)
                ->get();
        }

        $galleries = Gallery::active()->take(8)->get();

        return view('frontend.home', compact(
            'banners',
            'categories',
            'featuredProducts',
            'latestProducts',
            'popularProducts',
            'galleries'
        ));
    }

    public function about(): View
    {
        $categories = Category::active()->withCount('activeProducts')->get();
        $totalProducts = Product::active()->count();

        return view('frontend.about', compact('categories', 'totalProducts'));
    }

    public function gallery(): View
    {
        $selectedCategory = request('filter');
        $labels = Gallery::active()
            ->whereNotNull('category_label')
            ->where('category_label', '!=', '')
            ->distinct()
            ->pluck('category_label');

        $galleries = Gallery::active()
            ->when($selectedCategory, fn ($q) => $q->where('category_label', $selectedCategory))
            ->paginate(12)
            ->withQueryString();

        return view('frontend.gallery', compact('galleries', 'labels', 'selectedCategory'));
    }
}
