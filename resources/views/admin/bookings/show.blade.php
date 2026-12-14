@extends('layouts.admin')

@section('title', 'Booking Details — ' . $booking->booking_code)
@section('page_title', 'Booking ' . $booking->booking_code)
@section('page_subtitle', 'Review customer details and manage booking status')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h2 class="h5 fw-bold text-primary mb-1">{{ $booking->booking_code }}</h2>
                        <div class="small text-muted">Submitted {{ $booking->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <span class="badge {{ $booking->status_badge_class }} rounded-pill px-3 py-2 fs-6">{{ $booking->status }}</span>
                </div>

                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted">Customer Name</div>
                            <div class="fw-bold fs-6">{{ $booking->customer_name }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted">Phone / WhatsApp</div>
                            <div class="fw-bold fs-6">
                                <a href="tel:{{ $booking->phone }}" class="text-decoration-none">{{ $booking->phone }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted">Email Address</div>
                            <div class="fw-semibold">{{ $booking->email }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted">Preferred Date & Quantity</div>
                            <div class="fw-semibold">
                                {{ $booking->booking_date ? $booking->booking_date->format('d M Y') : 'Flexible' }} • {{ $booking->quantity }} Unit(s)
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted">Product Requested</div>
                            <div class="fw-bold text-primary fs-6">{{ $booking->product_name }}</div>
                            @if($booking->product_price)
                                <div class="text-success fw-bold">Quoted Price: ₹{{ number_format((float)$booking->product_price, 0) }}</div>
                            @endif
                            @if($booking->product)
                                <a href="{{ route('products.show', $booking->product->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill mt-2">
                                    View Product Page
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted mb-1">Customer Message / Vehicle Notes</div>
                            <div>{{ $booking->message ?: 'No additional notes provided.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4">
                <h3 class="h6 fw-bold text-primary mb-3 pb-2 border-bottom">Update Booking Status</h3>
                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ $booking->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Internal Admin Notes</label>
                        <textarea name="admin_notes" rows="4" class="form-control" placeholder="Add call follow-up notes, stock dispatch status...">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold rounded-3">Save Status Update</button>
                        <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $booking->phone) }}?text={{ urlencode("Hello {$booking->customer_name}, regarding your booking {$booking->booking_code} for {$booking->product_name} at DEBRUP AUTOMOBILE SOLUTION...") }}" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-3">
                            <i class="fa-brands fa-whatsapp me-1"></i>Message Customer on WhatsApp
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary rounded-3">Back to Bookings</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
