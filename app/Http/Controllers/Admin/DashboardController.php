<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Booking;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'total_categories' => Category::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'Pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'Confirmed')->count(),
            'completed_bookings' => Booking::where('status', 'Completed')->count(),
            'total_customers' => Booking::distinct('phone')->count('phone'),
            'total_banners' => Banner::count(),
            'total_galleries' => Gallery::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentBookings = Booking::with('product')
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with(['category', 'images'])
            ->withCount('images')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'latestProducts'));
    }
}
