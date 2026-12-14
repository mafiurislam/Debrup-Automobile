<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with('product');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('product_name', 'like', '%' . $search . '%');
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $statuses = Booking::STATUSES;

        return view('admin.bookings.index', compact('bookings', 'statuses'));
    }

    public function show(Booking $booking): View
    {
        $booking->load('product.category');
        $statuses = Booking::STATUSES;

        return view('admin.bookings.show', compact('booking', 'statuses'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Booking::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'admin_notes' => array_key_exists('admin_notes', $validated)
                ? $validated['admin_notes']
                : $booking->admin_notes,
        ]);

        return back()->with('success', "Booking {$booking->booking_code} updated to {$booking->status}.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $code = $booking->booking_code;
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Booking {$code} deleted.");
    }
}
