@extends('layouts.frontend')

@section('title', $product->name . ' — ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))
@section('meta_description', Str::limit($product->short_description, 155))

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $waMessage = "Hello DEBRUP AUTOMOBILE SOLUTION, I am interested in:\nProduct: {$product->name}\nPrice: {$product->formatted_price}\nLink: " . route('products.show', $product->slug);
        $galleryImages = $product->images;
    @endphp

    <!-- Breadcrumb Bar -->
    <div class="bg-light border-bottom py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Products</a></li>
                    @if($product->category)
                        <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category->slug) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Product Showcase -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5 align-items-start">
                <!-- LEFT SIDE: Large Main Product Image + Minimum 5 Thumbnails + Zoom -->
                <div class="col-lg-6">
                    <div id="detailMainStage" class="detail-main-stage" title="Click to zoom in full-screen">
                        <img id="detailMainImage" src="{{ $product->main_image_url }}" alt="{{ $product->name }}">
                        <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 rounded-pill px-3 py-2">
                            <i class="fa-solid fa-magnifying-glass-plus text-warning me-1"></i> Click to Zoom ({{ $galleryImages->count() }} Photos)
                        </span>
                    </div>

                    @if($galleryImages->isNotEmpty())
                        <div class="detail-thumb-grid">
                            @foreach($galleryImages as $idx => $img)
                                <button type="button"
                                        class="detail-thumb-btn {{ $idx === 0 ? 'active' : '' }}"
                                        data-full-src="{{ $img->image_url }}"
                                        data-caption="{{ $product->name }} — Photo {{ $idx + 1 }}">
                                    <img src="{{ $img->image_url }}" alt="{{ $product->name }} thumbnail {{ $idx + 1 }}" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- RIGHT SIDE: Product Info, Amount, Availability & Booking CTAs -->
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        @if($product->category)
                            <a href="{{ route('categories.show', $product->category->slug) }}" class="badge bg-primary-subtle text-primary text-decoration-none rounded-pill px-3 py-2 fw-bold">
                                <i class="{{ $product->category->icon ?: 'fa-solid fa-gears' }} me-1"></i>{{ $product->category->name }}
                            </a>
                        @endif
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">
                            <i class="fa-solid fa-circle-check me-1"></i>Available / Ready for Booking
                        </span>
                        @if($product->is_featured)
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                                <i class="fa-solid fa-star me-1"></i>Featured Part
                            </span>
                        @endif
                    </div>

                    <h1 class="h2 fw-extrabold text-primary mb-3">{{ $product->name }}</h1>

                    @if($product->sku || $product->vehicle_compatibility)
                        <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                            @if($product->sku)
                                <span><strong class="text-dark">Part SKU:</strong> {{ $product->sku }}</span>
                            @endif
                            @if($product->vehicle_compatibility)
                                <span><strong class="text-dark">Fits:</strong> {{ $product->vehicle_compatibility }}</span>
                            @endif
                        </div>
                    @endif

                    <!-- Amount / Price Highlight Card -->
                    <div class="p-4 rounded-4 mb-4" style="background: linear-gradient(135deg, #EFF6FF 0%, #FFF7ED 100%); border: 1px solid #BFDBFE;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small fw-bold text-uppercase text-muted">Amount / Price</div>
                                <div class="display-6 fw-extrabold text-primary mb-0">{{ $product->formatted_price }}</div>
                                <div class="small text-muted">GST Invoice available • Direct Counter & Fleet Supply</div>
                            </div>
                            <div class="text-end">
                                <div class="badge bg-white text-primary border shadow-sm px-3 py-2 rounded-pill">
                                    <i class="fa-solid fa-shield-halved text-warning me-1"></i>Genuine Quality Verified
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 fw-bold text-uppercase text-muted mb-2">Quick Overview</h2>
                        <p class="text-secondary lh-lg mb-0">{{ $product->short_description }}</p>
                    </div>

                    <!-- Primary Action Buttons -->
                    <div class="d-grid gap-3 d-sm-flex mb-4">
                        <a href="{{ route('booking.create', ['product' => $product->slug]) }}" class="btn btn-da-accent btn-lg flex-fill py-3">
                            <i class="fa-solid fa-calendar-check me-2"></i>Book Now
                        </a>
                        <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode($waMessage) }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp btn-lg flex-fill py-3">
                            <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Enquiry
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('contact.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-envelope me-2"></i>Contact for Enquiry
                        </a>
                        <a href="tel:{{ $siteSettings['phone'] ?? '9433053668' }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-phone me-2"></i>Call {{ $siteSettings['phone'] ?? '9433053668' }}
                        </a>
                    </div>

                    <!-- Trust Highlights -->
                    <div class="row g-2 small">
                        <div class="col-6">
                            <div class="p-2 px-3 rounded-3 bg-light border d-flex align-items-center gap-2">
                                <i class="fa-solid fa-truck-fast text-primary"></i>
                                <span>Fast Kolkata Counter Dispatch</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 px-3 rounded-3 bg-light border d-flex align-items-center gap-2">
                                <i class="fa-solid fa-wrench text-warning"></i>
                                <span>Expert Fitment Support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BELOW: Full Product Details & Specifications -->
            <div class="row mt-5 pt-4 border-top">
                <div class="col-lg-12">
                    <div class="bg-white rounded-4 border shadow-sm p-4 p-lg-5 mb-5">
                        <span class="section-kicker"><i class="fa-solid fa-file-lines"></i> Full Specifications</span>
                        <h2 class="h4 fw-bold text-primary mb-3">Full Product Details</h2>
                        <div class="text-secondary lh-lg" style="font-size: 0.98rem;">
                            {!! nl2br(e($product->details)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Product Photo Gallery Section -->
            @if($galleryImages->isNotEmpty())
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <span class="section-kicker"><i class="fa-solid fa-images"></i> Multi-Angle Inspection</span>
                            <h2 class="h4 fw-bold text-primary mb-0">Product Image Gallery ({{ $galleryImages->count() }} Photos)</h2>
                        </div>
                    </div>
                    <div class="row g-3">
                        @foreach($galleryImages as $idx => $img)
                            <div class="col-lg-2 col-md-4 col-6">
                                <div class="gallery-tile"
                                     style="height: 170px;"
                                     data-lightbox-group="product-detail-gallery"
                                     data-lightbox-src="{{ $img->image_url }}"
                                     data-lightbox-caption="{{ $product->name }} — Image {{ $idx + 1 }}">
                                    <img src="{{ $img->image_url }}" alt="{{ $product->name }} photo {{ $idx + 1 }}" loading="lazy">
                                    <div class="gallery-zoom-icon">
                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <section class="section-pad section-sky-band">
            <div class="container">
                <div class="mb-4">
                    <span class="section-kicker"><i class="fa-solid fa-layer-group"></i> Same Category</span>
                    <h2 class="h3 fw-bold text-primary mb-0">Related Products</h2>
                </div>
                <div class="row g-4">
                    @foreach($relatedProducts as $rel)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <x-product-card :product="$rel" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- More Products -->
    @if($moreProducts->isNotEmpty())
        <section class="section-pad">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="section-kicker"><i class="fa-solid fa-boxes-stacked"></i> Discover More</span>
                        <h2 class="h3 fw-bold text-primary mb-0">More Automobile Parts</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary rounded-pill fw-semibold">View All</a>
                </div>
                <div class="row g-4">
                    @foreach($moreProducts as $more)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <x-product-card :product="$more" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
