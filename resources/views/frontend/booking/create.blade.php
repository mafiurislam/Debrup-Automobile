@extends('layouts.frontend')

@section('title', 'Book Automobile Product / Enquiry — ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))

@section('content')
    <section class="inner-page-banner">
        <div class="container position-relative" style="z-index:2;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">Book / Enquiry</li>
                </ol>
            </nav>
            <h1 class="display-6 fw-extrabold mb-2">Product Booking & Enquiry Form</h1>
            <p class="mb-0 text-white-50">Submit your booking request to receive an instant unique Booking ID and counter confirmation.</p>
        </div>
    </section>

    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 shadow-lg border p-4 p-lg-5">
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <div class="rounded-4 bg-warning text-dark d-flex align-items-center justify-content-center" style="width:54px;height:54px;">
                                <i class="fa-solid fa-calendar-check fs-4"></i>
                            </div>
                            <div>
                                <h2 class="h4 fw-bold text-primary mb-0">Reserve Your Automobile Part</h2>
                                <p class="small text-muted mb-0">No online payment needed — submit your booking and our team will contact you promptly.</p>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('booking.store') }}" method="POST" class="row g-3">
                            @csrf

                            <div class="col-12">
                                <label class="form-label fw-bold small text-primary">Select Product *</label>
                                <select name="product_id" id="bookingProductSelect" class="form-select form-select-lg rounded-3 @error('product_id') is-invalid @enderror">
                                    <option value="">-- Choose an Automobile Product (or type custom part below) --</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}"
                                                data-name="{{ $prod->name }}"
                                                data-price="{{ $prod->formatted_price }}"
                                                {{ (old('product_id', $selectedProduct?->id) == $prod->id) ? 'selected' : '' }}>
                                            {{ $prod->name }} — {{ $prod->formatted_price }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12" id="customProductNameWrap" style="{{ old('product_id', $selectedProduct?->id) ? 'display:none;' : '' }}">
                                <label class="form-label fw-bold small text-primary">Or Enter Custom Product / Part Name</label>
                                <input type="text" name="product_name" value="{{ old('product_name', $selectedProduct?->name) }}" class="form-control rounded-3" placeholder="e.g. Volvo B11R Clutch Plate / Headlight Assembly">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-primary">Customer Full Name *</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control rounded-3 @error('customer_name') is-invalid @enderror" placeholder="Enter your full name" required>
                                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-primary">Phone / WhatsApp Number *</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded-3 @error('phone') is-invalid @enderror" placeholder="e.g. 9433053668" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-primary">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="you@example.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-primary">Preferred Date (Optional)</label>
                                <input type="date" name="booking_date" value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" class="form-control rounded-3 @error('booking_date') is-invalid @enderror">
                                @error('booking_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-primary">Quantity (Optional)</label>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="500" class="form-control rounded-3 @error('quantity') is-invalid @enderror">
                                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-primary">Message / Additional Vehicle Details</label>
                                <textarea name="message" rows="4" class="form-control rounded-3" placeholder="Share vehicle model, year, chassis/part number, or delivery notes...">{{ old('message') }}</textarea>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-da-accent btn-lg w-100 py-3">
                                    <i class="fa-solid fa-check-double me-2"></i>Confirm Booking Enquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    @if($selectedProduct)
                        <div class="bg-white rounded-4 shadow-sm border overflow-hidden mb-4">
                            <img src="{{ $selectedProduct->main_image_url }}" alt="{{ $selectedProduct->name }}" class="w-100" style="height:210px;object-fit:cover;">
                            <div class="p-4">
                                <span class="badge bg-warning text-dark mb-2">Selected Product</span>
                                <h3 class="h5 fw-bold text-primary">{{ $selectedProduct->name }}</h3>
                                <div class="fs-4 fw-extrabold text-primary mb-2">{{ $selectedProduct->formatted_price }}</div>
                                <p class="small text-muted mb-3">{{ Str::limit($selectedProduct->short_description, 120) }}</p>
                                <a href="{{ route('products.show', $selectedProduct->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100">
                                    <i class="fa-solid fa-arrow-left me-1"></i>Back to Product Details
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="p-4 rounded-4 text-white" style="background: linear-gradient(135deg, var(--da-navy-deep), var(--da-royal));">
                        <h3 class="h5 fw-bold text-white mb-3"><i class="fa-solid fa-circle-info text-warning me-2"></i>Need Immediate Help?</h3>
                        <p class="small text-white-50 mb-3">Our parts desk in Kolkata-700091 can verify OEM part numbers immediately over phone or WhatsApp.</p>
                        <div class="d-grid gap-2 small">
                            <div><i class="fa-brands fa-whatsapp text-success me-2"></i>WhatsApp: <strong>{{ $siteSettings['phone'] ?? '9433053668' }}</strong></div>
                            <div><i class="fa-solid fa-phone text-info me-2"></i>Call: <strong>{{ $siteSettings['call_number'] ?? '9432430360' }}</strong></div>
                            <div><i class="fa-solid fa-headset text-warning me-2"></i>Counter: <strong>{{ $siteSettings['counter_number'] ?? '9477814897' }}</strong></div>
                            <div><i class="fa-solid fa-envelope text-warning me-2"></i>{{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('bookingProductSelect');
        const customWrap = document.getElementById('customProductNameWrap');
        if (select && customWrap) {
            const toggleCustom = () => {
                customWrap.style.display = select.value ? 'none' : 'block';
            };
            select.addEventListener('change', toggleCustom);
            toggleCustom();
        }
    });
</script>
@endpush
