@extends('layouts.frontend')

@section('title', $product->name . ' — ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))
@section('meta_description', Str::limit($product->short_description, 155))
@section('meta_tags')
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product->name }} — {{ $product->formatted_price }}">
    <meta property="og:description" content="{{ implode(' • ', $product->card_points) }}">
    <meta property="og:image" content="{{ $product->main_image_url }}">
    <meta property="og:url" content="{{ route('products.show', $product->slug) }}">
@endsection

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $waMessage = "Hello DEBRUP AUTOMOBILE SOLUTION, I am interested in:\nProduct: {$product->name}\nPrice: {$product->formatted_price}\nLink: " . route('products.show', $product->slug);
        $galleryImages = $product->images;
        $productVideos = $product->videos;
        $qty = (int) ($product->stock_quantity ?? 0);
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
                <!-- LEFT SIDE: Large Main Product Image / Video + Thumbnails + Zoom -->
                <div class="col-lg-6">
                    <div id="detailMainStage" class="detail-main-stage" title="Click to zoom in full-screen">
                        <img id="detailMainImage" src="{{ $product->main_image_url }}" alt="{{ $product->name }}">
                        <video id="detailMainVideo" class="d-none w-100 h-100" controls playsinline preload="metadata" style="object-fit: cover; background: #000;"></video>
                        <span id="detailZoomBadge" class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 rounded-pill px-3 py-2">
                            <i class="fa-solid fa-magnifying-glass-plus text-warning me-1"></i> Click to Zoom ({{ $galleryImages->count() }} Photos{{ $productVideos->isNotEmpty() ? ', ' . $productVideos->count() . ' Video' . ($productVideos->count() > 1 ? 's' : '') : '' }})
                        </span>
                    </div>

                    @if($galleryImages->isNotEmpty() || $productVideos->isNotEmpty())
                        <div class="detail-thumb-grid">
                            @foreach($galleryImages as $idx => $img)
                                <button type="button"
                                        class="detail-thumb-btn {{ $idx === 0 ? 'active' : '' }}"
                                        data-media-type="image"
                                        data-full-src="{{ $img->image_url }}"
                                        data-caption="{{ $product->name }} — Photo {{ $idx + 1 }}">
                                    <img src="{{ $img->image_url }}" alt="{{ $product->name }} thumbnail {{ $idx + 1 }}" loading="lazy">
                                </button>
                            @endforeach
                            @foreach($productVideos as $vIdx => $vid)
                                <button type="button"
                                        class="detail-thumb-btn position-relative"
                                        data-media-type="video"
                                        data-full-src="{{ $vid->video_url }}"
                                        data-caption="{{ $product->name }} — Video {{ $vIdx + 1 }}">
                                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }} video {{ $vIdx + 1 }}" loading="lazy">
                                    <span class="detail-thumb-video-badge"><i class="fa-solid fa-play"></i></span>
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
                        @if($qty > 0)
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">
                                <i class="fa-solid fa-circle-check me-1"></i>Available ({{ $qty }} Units)
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-bold">
                                <i class="fa-solid fa-circle-xmark me-1"></i>Out of Stock
                            </span>
                        @endif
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
                        <h2 class="h6 fw-bold text-uppercase text-muted mb-2">Key Highlights & Overview</h2>
                        @if(!empty($product->card_points))
                            <ul class="list-unstyled d-grid gap-1 mb-2 small fw-semibold text-primary">
                                @foreach($product->card_points as $pt)
                                    <li><i class="fa-solid fa-circle-check text-danger me-2"></i>{{ $pt }}</li>
                                @endforeach
                            </ul>
                        @endif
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
        </div>
    </section>
@endsection
