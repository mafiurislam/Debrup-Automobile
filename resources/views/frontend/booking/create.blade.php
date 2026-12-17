@extends('layouts.frontend')

@section('title', ($selectedProduct ? $selectedProduct->name . ' — ' : '') . 'Confirm Booking — ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))

@if($selectedProduct)
    @section('meta_tags')
        <meta property="og:type" content="product">
        <meta property="og:title" content="{{ $selectedProduct->name }} — {{ $selectedProduct->formatted_price }}">
        <meta property="og:description" content="{{ implode(' • ', $selectedProduct->card_points) }}">
        <meta property="og:image" content="{{ $selectedProduct->main_image_url }}">
        <meta property="og:url" content="{{ route('products.show', $selectedProduct->slug) }}">
    @endsection
@endif

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $phoneDisplay = $siteSettings['phone'] ?? '9433053668';
        $callDisplay = $siteSettings['call_number'] ?? '9432430360';
    @endphp

    <x-inner-banner
        :title="$selectedProduct ? ($siteSettings['booking_banner_title'] ?? 'Confirm Your Part Booking') : 'Automobile Spare Parts Booking'"
        :subtitle="$siteSettings['booking_banner_subtitle'] ?? 'Genuine Car, Bus & Truck Spare Parts — Instant WhatsApp Booking Confirmation'"
        :badge="$siteSettings['booking_banner_badge'] ?? 'Instant WhatsApp Booking'"
        :bgImage="$siteSettings['booking_banner_image'] ?? 'seed/volvo-engine-real.jpg'">
        <x-slot:breadcrumb>
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Booking</li>
        </x-slot:breadcrumb>
    </x-inner-banner>

    <section class="section-pad section-sky-band">
        <div class="container">
            @if($selectedProduct)
                @php
                    $qtyAvailable = (int) ($selectedProduct->stock_quantity ?? 0);
                    $unitPrice = (float) $selectedProduct->price;
                    $points = $selectedProduct->card_points;
                    $productUrl = route('products.show', $selectedProduct->slug);
                    $imageUrl = $selectedProduct->main_image_url;

                    $initialLines = [
                        '✅ *BOOKING CONFIRMATION — DEBRUP AUTOMOBILE SOLUTION*',
                        '',
                        '*Product:* ' . $selectedProduct->name,
                        '*Price:* ' . $selectedProduct->formatted_price,
                        '*Quantity:* 1 Unit(s)',
                        '*Total Amount:* ₹' . number_format($unitPrice, 0),
                        '*Available Stock:* ' . $qtyAvailable . ' Units',
                    ];
                    if ($selectedProduct->sku) {
                        $initialLines[] = '*SKU:* ' . $selectedProduct->sku;
                    }
                    if (! empty($points)) {
                        $initialLines[] = '';
                        $initialLines[] = '*Key Highlights:*';
                        foreach ($points as $pt) {
                            $initialLines[] = '• ' . $pt;
                        }
                    }
                    $initialLines[] = '';
                    $initialLines[] = '*Product Image:* ' . $imageUrl;
                    $initialLines[] = '*Product Link:* ' . $productUrl;
                    $initialWaMessage = implode("\n", $initialLines);
                @endphp

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="bg-white rounded-4 shadow-lg border overflow-hidden">
                            <div class="row g-0">
                                <!-- Product Image / Media Column -->
                                <div class="col-lg-5 bg-dark position-relative d-flex flex-column justify-content-between" style="min-height: 360px;">
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $selectedProduct->name }}"
                                         class="w-100 h-100"
                                         style="object-fit: cover; min-height: 360px; max-height: 480px;">

                                    <div class="position-absolute top-0 start-0 m-3 d-flex flex-wrap gap-2">
                                        @if($selectedProduct->category)
                                            <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2">
                                                {{ $selectedProduct->category->name }}
                                            </span>
                                        @endif
                                        @if($selectedProduct->is_featured)
                                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                                                <i class="fa-solid fa-star me-1"></i>Featured
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Product Details & Confirm Booking Column -->
                                <div class="col-lg-7 p-4 p-lg-5 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            @if($selectedProduct->sku)
                                                <span class="badge bg-light text-secondary border px-3 py-1">SKU: {{ $selectedProduct->sku }}</span>
                                            @endif
                                            @if($qtyAvailable > 0)
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">
                                                    <i class="fa-solid fa-circle-check me-1"></i>{{ __('Qty') }}: {{ $qtyAvailable }} Available
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-bold">
                                                    <i class="fa-solid fa-circle-xmark me-1"></i>{{ __('Out of Stock') }}
                                                </span>
                                            @endif
                                        </div>

                                        <h1 class="h3 fw-extrabold text-primary mb-3">{{ $selectedProduct->name }}</h1>

                                        @if($selectedProduct->vehicle_compatibility)
                                            <p class="small text-muted mb-3">
                                                <strong class="text-dark">Fits:</strong> {{ $selectedProduct->vehicle_compatibility }}
                                            </p>
                                        @endif

                                        <!-- Price & Quantity Box -->
                                        <div class="p-3 rounded-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3"
                                             style="background: linear-gradient(135deg, #FEF2F2 0%, #FFF7ED 100%); border: 1px solid #FECACA;">
                                            <div>
                                                <div class="small fw-bold text-uppercase text-muted">{{ __('Price / Amount') }}</div>
                                                <div class="h2 fw-extrabold text-danger mb-0" id="bookingTotalPrice">{{ $selectedProduct->formatted_price }}</div>
                                                <div class="small text-muted">Unit Price: {{ $selectedProduct->formatted_price }}</div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <label for="bookingQtyInput" class="small fw-bold text-primary mb-0">Qty:</label>
                                                <div class="input-group input-group-sm" style="width: 118px;">
                                                    <button type="button" id="qtyMinusBtn" class="btn btn-outline-secondary fw-bold">-</button>
                                                    <input type="number" id="bookingQtyInput" class="form-control text-center fw-bold" value="1" min="1" max="{{ max(1, $qtyAvailable ?: 100) }}">
                                                    <button type="button" id="qtyPlusBtn" class="btn btn-outline-secondary fw-bold">+</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 3 Card Highlights -->
                                        @if(!empty($points))
                                            <ul class="list-unstyled d-grid gap-2 mb-3 small fw-semibold text-dark">
                                                @foreach($points as $pt)
                                                    <li class="d-flex align-items-start gap-2">
                                                        <i class="fa-solid fa-circle-check text-danger mt-1"></i>
                                                        <span>{{ $pt }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        @if($selectedProduct->short_description)
                                            <p class="small text-muted lh-base mb-4">{{ $selectedProduct->short_description }}</p>
                                        @endif
                                    </div>

                                    <!-- Big Confirm Booking Button (Sends Image + Full Details to WhatsApp) -->
                                    <div class="pt-3 border-top">
                                        <a id="confirmBookingWaBtn"
                                           href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode($initialWaMessage) }}"
                                           target="_blank"
                                           rel="noopener"
                                           data-wa-number="{{ $whatsappClean }}"
                                           data-product-name="{{ $selectedProduct->name }}"
                                           data-unit-price="{{ $unitPrice }}"
                                           data-formatted-price="{{ $selectedProduct->formatted_price }}"
                                           data-stock-qty="{{ $qtyAvailable }}"
                                           data-sku="{{ $selectedProduct->sku ?? '' }}"
                                           data-points='@json($points)'
                                           data-image-url="{{ $imageUrl }}"
                                           data-product-url="{{ $productUrl }}"
                                           class="btn btn-da-whatsapp btn-lg w-100 py-3 fs-5 fw-extrabold shadow">
                                            <i class="fa-brands fa-whatsapp me-2 fs-4 align-middle"></i>Confirm Booking
                                        </a>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 small">
                                            <a href="{{ $productUrl }}" class="text-decoration-none fw-semibold text-primary">
                                                <i class="fa-solid fa-arrow-left me-1"></i>Back to Product
                                            </a>
                                            <a href="tel:{{ $callDisplay }}" class="text-decoration-none fw-semibold text-dark">
                                                <i class="fa-solid fa-phone text-danger me-1"></i>Call Counter: {{ $callDisplay }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center mb-4">
                    <span class="section-kicker"><i class="fa-solid fa-calendar-check"></i> Select a Part to Book</span>
                    <h1 class="section-title mb-1">Choose an Automobile Part for Booking</h1>
                    <p class="small text-muted mb-0">Click <strong>Book Now</strong> on any product below to review its image, price &amp; details and confirm via WhatsApp.</p>
                </div>

                <div class="row g-2 g-md-4">
                    @forelse($products as $prod)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                            <x-product-card :product="$prod" />
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted mb-3">No active products available right now.</p>
                            <a href="{{ route('home') }}" class="btn btn-da-royal">Back to Home</a>
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </section>
@endsection

@if($selectedProduct)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qtyInput = document.getElementById('bookingQtyInput');
    const minusBtn = document.getElementById('qtyMinusBtn');
    const plusBtn = document.getElementById('qtyPlusBtn');
    const totalEl = document.getElementById('bookingTotalPrice');
    const confirmBtn = document.getElementById('confirmBookingWaBtn');

    if (!qtyInput || !confirmBtn) return;

    const unitPrice = parseFloat(confirmBtn.dataset.unitPrice || '0');
    const waNumber = confirmBtn.dataset.waNumber || '919433053668';
    const productName = confirmBtn.dataset.productName || '';
    const stockQty = confirmBtn.dataset.stockQty || '0';
    const sku = confirmBtn.dataset.sku || '';
    const imageUrl = confirmBtn.dataset.imageUrl || '';
    const productUrl = confirmBtn.dataset.productUrl || '';
    let points = [];
    try {
        points = JSON.parse(confirmBtn.dataset.points || '[]');
    } catch (e) {}

    function syncBookingState() {
        let qty = parseInt(qtyInput.value || '1', 10);
        if (isNaN(qty) || qty < 1) qty = 1;
        const maxQty = parseInt(qtyInput.getAttribute('max') || '100', 10);
        if (qty > maxQty) qty = maxQty;
        qtyInput.value = qty;

        const total = Math.round(unitPrice * qty);
        const formattedTotal = '₹' + total.toLocaleString('en-IN');
        const formattedUnit = '₹' + Math.round(unitPrice).toLocaleString('en-IN');
        if (totalEl) totalEl.textContent = formattedTotal;

        const lines = [
            '✅ *BOOKING CONFIRMATION — DEBRUP AUTOMOBILE SOLUTION*',
            '',
            '*Product:* ' + productName,
            '*Price:* ' + formattedUnit,
            '*Quantity:* ' + qty + ' Unit(s)',
            '*Total Amount:* ' + formattedTotal,
            '*Available Stock:* ' + stockQty + ' Units',
        ];
        if (sku) lines.push('*SKU:* ' + sku);
        if (Array.isArray(points) && points.length) {
            lines.push('');
            lines.push('*Key Highlights:*');
            points.forEach(pt => lines.push('• ' + pt));
        }
        lines.push('');
        lines.push('*Product Image:* ' + imageUrl);
        lines.push('*Product Link:* ' + productUrl);

        confirmBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
    }

    minusBtn?.addEventListener('click', () => {
        qtyInput.value = Math.max(1, parseInt(qtyInput.value || '1', 10) - 1);
        syncBookingState();
    });

    plusBtn?.addEventListener('click', () => {
        const maxQty = parseInt(qtyInput.getAttribute('max') || '100', 10);
        qtyInput.value = Math.min(maxQty, parseInt(qtyInput.value || '1', 10) + 1);
        syncBookingState();
    });

    qtyInput.addEventListener('input', syncBookingState);
    syncBookingState();
});
</script>
@endpush
@endif
