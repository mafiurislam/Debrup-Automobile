@extends('layouts.frontend')

@section('title', ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION') . ' — Genuine Automobile Parts & Booking')

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
    @endphp

    {{-- ================================================================
         SECTION A: FULL-WIDTH HERO BANNER CAROUSEL + PORTAL SEARCH BAR
         ================================================================ --}}
    <section class="hero-portal-wrapper">
        @if($banners->isNotEmpty())
            <div id="heroBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5500">
                @if($banners->count() > 1)
                    <div class="carousel-indicators" style="bottom: 62px;">
                        @foreach($banners as $idx => $banner)
                            <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach($banners as $idx => $banner)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            <div class="hero-slide-item" style="background-image: url('{{ $banner->image_url }}');">
                                <div class="hero-slide-overlay"></div>
                                <div class="container hero-slide-content">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            @if($banner->badge_text)
                                                <div class="hero-badge">
                                                    <i class="fa-solid fa-shield-halved"></i>
                                                    {{ $banner->badge_text }}
                                                </div>
                                            @endif
                                            <h1 class="hero-title">{{ $banner->title }}</h1>
                                            @if($banner->subtitle)
                                                <p class="hero-subtitle">{{ $banner->subtitle }}</p>
                                            @endif
                                            <div class="d-flex flex-wrap gap-3">
                                                <a href="{{ $banner->primary_button_url ?: route('products.index') }}" class="btn btn-da-accent btn-lg px-4">
                                                    <i class="fa-solid fa-compass me-2"></i>{{ $banner->primary_button_text ?: 'Explore Products' }}
                                                </a>
                                                <a href="{{ $banner->secondary_button_url ?: route('contact.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                                                    <i class="fa-solid fa-phone-volume me-2"></i>{{ $banner->secondary_button_text ?: 'Contact Us' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($banners->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev" style="width: 6%;">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next" style="width: 6%;">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        @endif

        <!-- Floating Portal Quick-Search Widget (WBTDCL Portal Style) -->
        <div class="container hero-search-dock">
            <div class="hero-search-card">
                <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-lg-5 col-md-6">
                        <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                            <i class="fa-solid fa-magnifying-glass me-1 text-warning"></i> Search Automobile Part / Model
                        </label>
                        <input type="text" name="search" class="form-control form-control-lg rounded-3" placeholder="e.g. Volvo Water Pump, Brake Rotor, Turbocharger...">
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                            <i class="fa-solid fa-layer-group me-1 text-warning"></i> Select Part Category
                        </label>
                        <select name="category" class="form-select form-select-lg rounded-3">
                            <option value="">All Automobile Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }} ({{ $cat->active_products_count }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-12">
                        <button type="submit" class="btn btn-da-royal btn-lg w-100 rounded-3">
                            <i class="fa-solid fa-search me-2"></i>Find Spare Parts
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION B: WELCOME TO DEBRUP AUTOMOBILE SOLUTION
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . ltrim($siteSettings['about_image'] ?? 'seed/debrup-brand-banner.jpg', '/')) }}"
                             alt="{{ $siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION' }}"
                             class="img-fluid rounded-4 shadow-lg border border-3 border-white w-100"
                             style="object-fit: cover; min-height: 320px;">
                        <div class="position-absolute bottom-0 start-0 m-3 bg-white rounded-4 shadow p-3 d-none d-sm-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                                <i class="fa-solid fa-award fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-extrabold text-primary fs-5 lh-1">{{ $siteSettings['about_years'] ?? '15+' }} Years</div>
                                <div class="small text-muted fw-semibold">Trusted Auto Care & Parts</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="section-kicker"><i class="fa-solid fa-car-burst"></i> About Our Portal</span>
                    <h2 class="section-title">{{ $siteSettings['about_title'] ?? 'Welcome to DEBRUP AUTOMOBILE SOLUTION' }}</h2>
                    <div class="section-accent-bar mb-3"></div>
                    <p class="fw-semibold text-primary fs-6 mb-3">
                        {{ $siteSettings['about_subtitle'] ?? 'From Volvo Commercial Fleets to Everyday Compacts: Expert Repairs & Genuine Spare Parts.' }}
                    </p>
                    <p class="text-muted lh-lg mb-4">
                        {!! nl2br(e(Str::limit($siteSettings['about_content'] ?? '', 430))) !!}
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #EFF6FF; border: 1px solid #BFDBFE;">
                                <div class="fs-4 fw-extrabold text-primary">{{ $siteSettings['about_parts_count'] ?? '2500+' }}</div>
                                <div class="small fw-semibold text-muted">Genuine Parts</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #FFF7ED; border: 1px solid #FED7AA;">
                                <div class="fs-4 fw-extrabold text-warning">{{ $siteSettings['about_clients_count'] ?? '1200+' }}</div>
                                <div class="small fw-semibold text-muted">Happy Clients</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
                                <div class="fs-4 fw-extrabold text-success">100%</div>
                                <div class="small fw-semibold text-muted">OEM Quality</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('about') }}" class="btn btn-da-royal">
                            <i class="fa-solid fa-circle-info me-2"></i>Learn More
                        </a>
                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp px-4">
                            <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Counter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION D: FEATURED PRODUCTS
         ================================================================ --}}
    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-star"></i> Top Highlights</span>
                    <h2 class="section-title mb-0">Featured Automobile Products</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-da-royal">
                    Explore All Products <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($featuredProducts as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info rounded-4 text-center py-4">
                            No featured products yet. Add products from the Admin Dashboard!
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION E: LATEST PRODUCTS
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-bolt"></i> Fresh Inventory</span>
                    <h2 class="section-title mb-0">Latest Arrivals</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    View Latest Stock <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($latestProducts->take(4) as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION F: POPULAR PRODUCTS (Royal Navy Showcase Band)
         ================================================================ --}}
    <section class="section-pad section-navy-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-fire"></i> Most Demanded</span>
                    <h2 class="section-title mb-0">Popular Spare Parts & Assemblies</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn btn-da-accent">
                    Browse Popular Parts <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($popularProducts->take(4) as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION G: PRODUCT & WORKSHOP GALLERY (With Lightbox)
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-camera-retro"></i> Visual Showcase</span>
                    <h2 class="section-title mb-0">Product & Workshop Gallery</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('gallery') }}" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    Open Full Gallery <i class="fa-solid fa-images ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach($galleries as $item)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="gallery-tile"
                             data-lightbox-group="home-gallery"
                             data-lightbox-src="{{ $item->image_url }}"
                             data-lightbox-caption="{{ $item->title }}{{ $item->caption ? ' — ' . $item->caption : '' }}">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                            <div class="gallery-zoom-icon">
                                <i class="fa-solid fa-magnifying-glass-plus"></i>
                            </div>
                            <div class="gallery-tile-overlay">
                                @if($item->category_label)
                                    <span class="badge bg-warning text-dark align-self-start mb-1" style="font-size:0.68rem;">{{ $item->category_label }}</span>
                                @endif
                                <div class="fw-bold small lh-sm">{{ Str::limit($item->title, 44) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION H: WHY CHOOSE US
         ================================================================ --}}
    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-thumbs-up"></i> Our Promise</span>
                <h2 class="section-title">Why Choose DEBRUP AUTOMOBILE SOLUTION?</h2>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #091B3A, #15459B);">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Professional Service</h3>
                        <p class="small text-muted mb-0 lh-lg">Expert mechanical, electrical diagnostics, AC repair, and bodywork tailored for Volvo commercial vehicles and all passenger cars.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #F97316, #F59E0B);">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Genuine OEM Parts</h3>
                        <p class="small text-muted mb-0 lh-lg">100% authentic, GST-billed automobile spare parts inspected for durability, precision fitment, and long highway mileage.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #0284C7, #0EA5E9);">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Easy Online Booking</h3>
                        <p class="small text-muted mb-0 lh-lg">Reserve any part online in seconds with instant Booking ID generation or message our counter directly on WhatsApp.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #16A34A, #22C55E);">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Dedicated Support</h3>
                        <p class="small text-muted mb-0 lh-lg">Three active lines for WhatsApp, Call & Parts Counter plus contract-based fleet maintenance plans for bus & truck operators.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION I: CONTACT & ENQUIRY
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="p-4 p-lg-5 rounded-4 h-100 text-white d-flex flex-column justify-content-between"
                         style="background: linear-gradient(135deg, var(--da-navy-deep) 0%, var(--da-royal) 100%); box-shadow: 0 18px 40px rgba(9, 27, 58, 0.2);">
                        <div>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-3">
                                <i class="fa-solid fa-phone-volume me-1"></i> DIRECT HELPLINE
                            </span>
                            <h2 class="h3 fw-extrabold text-white mb-3">Contact & Instant Parts Enquiry</h2>
                            <p class="text-white-50 small lh-lg mb-4">
                                Need urgent Volvo spares, multi-brand parts pricing, or contract-based fleet maintenance? Connect directly with our Kolkata counter.
                            </p>

                            <div class="d-grid gap-3">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.1);">
                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-brands fa-whatsapp fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-warning fw-semibold">WhatsApp & Primary Contact</div>
                                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="text-white fw-bold fs-5 text-decoration-none">
                                            {{ $siteSettings['phone'] ?? '9433053668' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.1);">
                                    <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-solid fa-envelope fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-warning fw-semibold">Official Email</div>
                                        <a href="mailto:{{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}" class="text-white fw-bold text-decoration-none">
                                            {{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.1);">
                                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-solid fa-location-dot fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-warning fw-semibold">Location & GST</div>
                                        <div class="text-white fw-semibold small">{{ $siteSettings['address'] ?? 'Kolkata - 700091, West Bengal' }}</div>
                                        @if(!empty($siteSettings['gst_number']))
                                            <div class="text-white-50 small">GST: {{ $siteSettings['gst_number'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                            <i class="fa-regular fa-clock text-warning me-1"></i>
                            {{ $siteSettings['working_hours'] ?? 'Mon - Sat: 9:00 AM - 8:30 PM' }}
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm h-100">
                        <h3 class="h4 fw-bold text-primary mb-2">Send Us a Quick Message</h3>
                        <p class="text-muted small mb-4">Have a question about part availability, vehicle compatibility, or bulk fleet orders? Write to us below.</p>

                        @if(session('contact_success'))
                            <div class="alert alert-success rounded-3 border-0 shadow-sm">
                                <i class="fa-solid fa-circle-check me-2"></i>{{ session('contact_success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Your Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3 @error('name') is-invalid @enderror" placeholder="Enter your name" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Phone / WhatsApp Number *</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded-3 @error('phone') is-invalid @enderror" placeholder="e.g. 9433053668" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="you@example.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subject / Vehicle Model</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control rounded-3" placeholder="e.g. Volvo B9R Spares Enquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message / Part Requirements *</label>
                                <textarea name="message" rows="4" class="form-control rounded-3 @error('message') is-invalid @enderror" placeholder="Describe the automobile parts or service you need..." required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-da-accent px-5 py-2">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Submit Enquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
