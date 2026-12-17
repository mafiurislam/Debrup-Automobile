@extends('layouts.frontend')

@section('title', 'Booking Confirmed — ' . $booking->booking_code)

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $imageLine = $booking->product ? ("\nImage: " . $booking->product->main_image_url) : '';
        $priceLine = $booking->product_price ? ("\nPrice: ₹" . number_format((float) $booking->product_price, 0)) : '';
        $waConfirmText = "Hello DEBRUP AUTOMOBILE SOLUTION, I have submitted a booking:\nBooking ID: {$booking->booking_code}\nProduct: {$booking->product_name}{$priceLine}\nName: {$booking->customer_name}\nPhone: {$booking->phone}\nQty: {$booking->quantity}{$imageLine}";
    @endphp

    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 shadow-lg border overflow-hidden">
                        <div class="p-4 p-md-5 text-center text-white" style="background: linear-gradient(135deg, #091B3A, #15459B, #0EA5E9);">
                            <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width:74px;height:74px;">
                                <i class="fa-solid fa-check fs-1"></i>
                            </div>
                            <h1 class="h2 fw-extrabold text-white mb-2">Booking Enquiry Confirmed!</h1>
                            <p class="mb-3 text-white-50">Thank you, {{ $booking->customer_name }}. Your booking has been saved and assigned to our parts counter.</p>
                            <div class="d-inline-block bg-white text-primary px-4 py-2 rounded-pill fw-extrabold fs-5 shadow-sm">
                                Booking ID: {{ $booking->booking_code }}
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="small text-muted">Product Requested</div>
                                        <div class="fw-bold text-primary">{{ $booking->product_name }}</div>
                                        @if($booking->product_price)
                                            <div class="small text-success fw-bold mt-1">Amount: ₹{{ number_format((float) $booking->product_price, 0) }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="small text-muted">Status</div>
                                        <span class="badge {{ $booking->status_badge_class }} rounded-pill px-3 py-2 mt-1">{{ $booking->status }}</span>
                                        <div class="small text-muted mt-1">Submitted: {{ $booking->created_at->format('d M Y, h:i A') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="small text-muted">Customer Name</div>
                                        <div class="fw-semibold">{{ $booking->customer_name }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="small text-muted">Phone Number</div>
                                        <div class="fw-semibold">{{ $booking->phone }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="small text-muted">Email</div>
                                        <div class="fw-semibold text-break">{{ $booking->email }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="small text-muted">Quantity</div>
                                        <div class="fw-semibold">{{ $booking->quantity }} Unit(s)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="small text-muted">Preferred Date</div>
                                        <div class="fw-semibold">{{ $booking->booking_date ? $booking->booking_date->format('d M Y') : 'Flexible / As soon as available' }}</div>
                                    </div>
                                </div>
                                @if($booking->message)
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded-3 border">
                                            <div class="small text-muted">Additional Notes</div>
                                            <div>{{ $booking->message }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode($waConfirmText) }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp px-4 py-2">
                                    <i class="fa-brands fa-whatsapp me-2"></i>Send Booking ID on WhatsApp
                                </a>
                                <button type="button" onclick="window.print()" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                                    <i class="fa-solid fa-print me-2"></i>Print Receipt
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-da-royal">
                                    <i class="fa-solid fa-boxes-stacked me-2"></i>Browse More Products
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
