<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $selectedProduct = null;

        if ($productSlug = $request->query('product')) {
            $selectedProduct = Product::active()
                ->with(['category', 'images', 'videos'])
                ->where(function ($q) use ($productSlug) {
                    $q->where('slug', $productSlug)
                        ->orWhere('id', is_numeric($productSlug) ? (int) $productSlug : 0);
                })
                ->first();
        }

        $products = $selectedProduct
            ? collect([$selectedProduct])
            : Product::active()->with(['category', 'images', 'videos'])->latest()->take(12)->get();

        return view('frontend.booking.create', compact('products', 'selectedProduct'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'product_name' => ['required_without:product_id', 'nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['required', 'email', 'max:150'],
            'booking_date' => ['nullable', 'date', 'after_or_equal:today'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid phone or WhatsApp number.',
            'booking_date.after_or_equal' => 'Preferred booking date cannot be in the past.',
        ]);

        $product = ! empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : null;

        $booking = Booking::create([
            'booking_code' => Booking::generateBookingCode(),
            'product_id' => $product?->id,
            'product_name' => $product?->name ?? trim((string) $validated['product_name']),
            'product_price' => $product?->price,
            'customer_name' => trim($validated['customer_name']),
            'phone' => trim($validated['phone']),
            'email' => trim($validated['email']),
            'booking_date' => $validated['booking_date'] ?? null,
            'quantity' => $validated['quantity'] ?? 1,
            'message' => $validated['message'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('booking.confirmation', $booking->booking_code)
            ->with('success', 'Your booking enquiry has been submitted successfully!');
    }

    public function confirmation(string $bookingCode): View
    {
        $booking = Booking::with('product')->where('booking_code', $bookingCode)->firstOrFail();

        return view('frontend.booking.confirmation', compact('booking'));
    }
}
