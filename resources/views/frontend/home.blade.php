@extends('layouts.frontend')

@section('title', ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION') . ' — Car, Bus & Truck Spare Parts (Retail & Wholesale)')

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $phoneDisplay = $siteSettings['phone'] ?? '9433053668';
        $callDisplay = $siteSettings['call_number'] ?? '9432430360';
        $domainDisplay = $siteSettings['domain'] ?? 'debrupautomobile.com';

        $popularMakers = [
            ['name' => 'Volvo', 'type' => 'Bus & Truck', 'logo' => 'assets/images/makers/volvo.svg'],
            ['name' => 'Tata', 'type' => 'Car, Bus & Truck', 'logo' => 'assets/images/makers/tata.svg'],
            ['name' => 'Ashok Leyland', 'type' => 'Bus & Truck', 'logo' => 'assets/images/makers/ashok-leyland.svg'],
            ['name' => 'Mahindra', 'type' => 'Car & Commercial', 'logo' => 'assets/images/makers/mahindra.svg'],
            ['name' => 'Maruti Suzuki', 'type' => 'Car & SUV', 'logo' => 'assets/images/makers/maruti-suzuki.svg'],
            ['name' => 'Hyundai', 'type' => 'Car & SUV', 'logo' => 'assets/images/makers/hyundai.svg'],
            ['name' => 'Toyota', 'type' => 'Car & MPV', 'logo' => 'assets/images/makers/toyota.svg'],
            ['name' => 'BharatBenz', 'type' => 'Heavy Truck', 'logo' => 'assets/images/makers/bharatbenz.svg'],
            ['name' => 'Eicher', 'type' => 'Bus & Truck', 'logo' => 'assets/images/makers/eicher.svg'],
            ['name' => 'Honda', 'type' => 'Sedan & SUV', 'logo' => 'assets/images/makers/honda.svg'],
            ['name' => 'Kia', 'type' => 'Car & SUV', 'logo' => 'assets/images/makers/kia.svg'],
            ['name' => 'Volkswagen', 'type' => 'Car & Fleet', 'logo' => 'assets/images/makers/volkswagen.svg'],
        ];

        $trustedBrands = [
            ['name' => 'Bosch', 'tag' => 'Electrical & Fuel'],
            ['name' => 'Valeo', 'tag' => 'Clutch & Cooling'],
            ['name' => 'Uno Minda', 'tag' => 'Switches & Lights'],
            ['name' => 'Wabco', 'tag' => 'Air Brake Systems'],
            ['name' => 'Knorr-Bremse', 'tag' => 'Heavy Braking'],
            ['name' => 'Gabriel', 'tag' => 'Shock Absorbers'],
            ['name' => 'Monroe', 'tag' => 'Suspension Ride'],
            ['name' => 'Mahle', 'tag' => 'Engine & Filters'],
            ['name' => 'Hella', 'tag' => 'Headlamps & Horns'],
            ['name' => 'Sachs', 'tag' => 'Drivetrain & Clutch'],
            ['name' => 'Elofic', 'tag' => 'Oil & Air Filters'],
            ['name' => 'Motherson', 'tag' => 'Wiring & Mirrors'],
        ];
    @endphp

    {{-- ================================================================
         SECTION A: HERO BANNER CAROUSEL + BOODMO-STYLE MULTI-TAB SEARCH DOCK
         ================================================================ --}}
    <section class="hero-portal-wrapper">
        @if($banners->isNotEmpty())
            <div id="heroBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5500">
                @if($banners->count() > 1)
                    <div class="carousel-indicators" style="bottom: 20px;">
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
                                    <div class="row align-items-center g-4">
                                        <div class="col-lg-7 text-center">
                                            <div class="hero-badge">
                                                <i class="fa-solid fa-shield-halved"></i>
                                                {{ $banner->badge_text ?: 'RETAIL & WHOLESALE • CAR, BUS & TRUCK SPARE PARTS' }}
                                            </div>
                                            <h1 class="hero-title">{{ $banner->title }}</h1>
                                            @if($banner->subtitle)
                                                <p class="hero-subtitle mx-auto">{{ $banner->subtitle }}</p>
                                            @endif
                                            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 gap-md-3">
                                                <a href="{{ $banner->primary_button_url ?: route('products.index') }}" class="btn btn-da-accent btn-lg px-4">
                                                    <i class="fa-solid fa-compass me-2"></i>{{ $banner->primary_button_text ?: __('Explore All Products') }}
                                                </a>
                                                <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode('Hello DEBRUP AUTOMOBILE SOLUTION, I want to order spare parts.') }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp btn-lg px-4">
                                                    <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp: {{ $phoneDisplay }}
                                                </a>
                                                <a href="tel:{{ $callDisplay }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                                                    <i class="fa-solid fa-phone-volume me-2"></i>{{ $callDisplay }}
                                                </a>
                                            </div>
                                        </div>

                                        @if(($bannerParts ?? collect())->isNotEmpty())
                                            <div class="col-lg-5 d-flex justify-content-center">
                                                <div class="hero-single-part-fader" data-hero-parts-slider>
                                                    @foreach($bannerParts->take(8) as $pIdx => $part)
                                                        <a href="{{ route('products.show', $part->slug) }}"
                                                           class="hero-part-fade-slide {{ $pIdx === 0 ? 'active' : '' }}"
                                                           aria-label="{{ $part->name }}">
                                                            <img src="{{ $part->main_image_url }}" alt="{{ $part->name }}" loading="lazy">
                                                        </a>
                                                    @endforeach

                                                    @if($bannerParts->take(8)->count() > 1)
                                                        <button type="button" class="hero-parts-nav-btn prev" data-hero-parts-prev aria-label="Previous Image">
                                                            <i class="fa-solid fa-chevron-left"></i>
                                                        </button>
                                                        <button type="button" class="hero-parts-nav-btn next" data-hero-parts-next aria-label="Next Image">
                                                            <i class="fa-solid fa-chevron-right"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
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
    </section>

    {{-- ================================================================
         SECTION B: SEARCH BY CATEGORY (Boodmo-Style Visual Directory)
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-layer-group"></i> {{ __($siteSettings['home_cat_kicker'] ?? 'Search by Category') }}</span>
                    <h2 class="section-title mb-0">{{ __($siteSettings['home_cat_title'] ?? 'Browse Genuine Car, Bus & Truck Parts') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index', ['vehicle_type' => 'car']) }}" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3">
                        <i class="fa-solid fa-car me-1"></i>{{ __('Car') }}
                    </a>
                    <a href="{{ route('products.index', ['vehicle_type' => 'bus']) }}" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3">
                        <i class="fa-solid fa-bus me-1"></i>{{ __('Bus') }}
                    </a>
                    <a href="{{ route('products.index', ['vehicle_type' => 'truck']) }}" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-3">
                        <i class="fa-solid fa-truck me-1"></i>{{ __('Truck') }}
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-da-royal btn-sm px-3">
                        {{ __('All Categories') }} <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="row g-2 g-md-4">
                @foreach($categories as $category)
                    <div class="col-lg-4 col-md-6 col-6">
                        <a href="{{ route('categories.show', $category->slug) }}" class="category-portal-card">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                            <div class="category-portal-overlay"></div>
                            <span class="category-count-pill">
                                {{ $category->active_products_count }} {{ Str::plural('Part', $category->active_products_count) }}
                            </span>
                            <div class="category-portal-body">
                                <div class="category-icon-chip">
                                    <i class="{{ $category->icon ?: 'fa-solid fa-gears' }}"></i>
                                </div>
                                <h3 class="h5 fw-extrabold text-white mb-1">{{ $category->name }}</h3>
                                <p class="small text-white-50 mb-2">{{ Str::limit($category->description, 88) }}</p>
                                <span class="small fw-bold text-white">
                                    {{ __('Explore All Products') }} <i class="fa-solid fa-arrow-right ms-1 text-danger"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION D: SEARCH BY VEHICLE TYPE & POPULAR MAKERS (Car, Bus & Truck)
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-car-burst"></i> {{ __($siteSettings['home_makers_kicker'] ?? 'Car, Bus & Truck Spare Parts') }}</span>
                <h2 class="section-title">{{ __($siteSettings['home_makers_title'] ?? 'Search by Vehicle Type & Popular Makers') }}</h2>
                <p class="text-muted small mx-auto" style="max-width: 650px;">{{ $siteSettings['home_makers_subtitle'] ?? 'Select your vehicle category or maker below to explore OEM and aftermarket spare parts available for Retail & Wholesale in Kolkata, West Bengal.' }}</p>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <!-- Vehicle Segments Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'car']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none p-3">
                        <img src="{{ \App\Support\MediaStorage::url('seed/part-body-1.jpg') }}" alt="{{ __('Car Spare Parts') }}" class="vehicle-segment-thumb flex-shrink-0" loading="lazy">
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Car Spare Parts') }}</div>
                            <div class="small text-muted">Hatchback, Sedan, SUV & MPV Spares</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'bus']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none p-3">
                        <img src="{{ \App\Support\MediaStorage::url('seed/hero-bus-highway.jpg') }}" alt="{{ __('Bus & Coach Spare Parts') }}" class="vehicle-segment-thumb flex-shrink-0" loading="lazy">
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Bus & Coach Spare Parts') }}</div>
                            <div class="small text-muted">Volvo B7R / B9R / B11R, Luxury & City Bus</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'truck']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none p-3">
                        <img src="{{ \App\Support\MediaStorage::url('seed/hero-truck-fleet.jpg') }}" alt="{{ __('Truck & Heavy Commercial') }}" class="vehicle-segment-thumb flex-shrink-0" loading="lazy">
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Truck & Heavy Commercial') }}</div>
                            <div class="small text-muted">Heavy Haulers, Tippers & Fleet Trucks</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Popular Makers Grid -->
            <div class="row g-2 g-md-3">
                @foreach($popularMakers as $maker)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                        <a href="{{ route('products.index', ['maker' => $maker['name']]) }}" class="maker-card">
                            <img src="{{ asset($maker['logo']) }}" alt="{{ $maker['name'] }} Logo" class="maker-logo-img mb-2" loading="lazy">
                            <div class="fw-bold small">{{ $maker['name'] }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $maker['type'] }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION E: FEATURED PRODUCTS
         ================================================================ --}}
    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-star"></i> {{ __($siteSettings['home_featured_kicker'] ?? 'Top Highlights') }}</span>
                    <h2 class="section-title mb-0">{{ __($siteSettings['home_featured_title'] ?? 'Featured Automobile Products') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-da-royal">
                    {{ __('Explore All Products') }} <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-2 g-md-4">
                @forelse($featuredProducts as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">
                            No featured products yet. Add products from the Admin Dashboard!
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION F: LATEST PRODUCTS
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-bolt"></i> {{ __($siteSettings['home_latest_kicker'] ?? 'Fresh Inventory') }}</span>
                    <h2 class="section-title mb-0">{{ __($siteSettings['home_latest_title'] ?? 'Latest Arrivals') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    {{ __('View Latest Stock') }} <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-2 g-md-4">
                @foreach($latestProducts->take(4) as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION K: WHY CHOOSE US
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-thumbs-up"></i> {{ __($siteSettings['home_why_kicker'] ?? 'Our Promise') }}</span>
                <h2 class="section-title">{{ __($siteSettings['home_why_title'] ?? 'Why Choose DEBRUP AUTOMOBILE SOLUTION?') }}</h2>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #111318, #B91C1C);">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">{{ $siteSettings['why_1_title'] ?? 'Car, Bus & Truck Experts' }}</h3>
                        <p class="small text-muted mb-0 lh-lg">{{ $siteSettings['why_1_desc'] ?? 'Complete mechanical, electrical diagnostics, AC repair & genuine spare parts for Volvo buses, commercial trucks, and passenger cars.' }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #DC2626, #991B1B);">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">{{ $siteSettings['why_2_title'] ?? 'Retail + Wholesale Pricing' }}</h3>
                        <p class="small text-muted mb-0 lh-lg">{{ $siteSettings['why_2_desc'] ?? '100% authentic, GST-billed OEM & quality aftermarket spares available for single retail buyers and bulk wholesale orders.' }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #07080C, #374151);">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">{{ $siteSettings['why_3_title'] ?? 'Phone & WhatsApp Order' }}</h3>
                        <p class="small text-muted mb-0 lh-lg">{{ $siteSettings['why_3_desc'] ?? "Instant part confirmation & order booking via Phone ({$callDisplay}), WhatsApp ({$phoneDisplay}), or online enquiry form." }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #16A34A, #22C55E);">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">{{ $siteSettings['why_4_title'] ?? 'Kolkata Dispatch & Support' }}</h3>
                        <p class="small text-muted mb-0 lh-lg">{{ $siteSettings['why_4_desc'] ?? 'Fast counter pickup in Kolkata, West Bengal and contract-based fleet maintenance across Eastern India.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION L: CONTACT & INSTANT ORDER ENQUIRY
         ================================================================ --}}
    <section class="section-pad section-light-band">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="p-4 p-lg-5 rounded-4 h-100 text-white d-flex flex-column justify-content-between"
                         style="background: linear-gradient(135deg, #07080C 0%, #14171F 55%, #991B1B 100%); box-shadow: 0 18px 40px rgba(7, 8, 12, 0.25);">
                        <div>
                            <span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-bold mb-3">
                                <i class="fa-solid fa-phone-volume me-1"></i> {{ __($siteSettings['home_contact_badge'] ?? 'Order via Phone & WhatsApp') }}
                            </span>
                            <h2 class="h3 fw-extrabold text-white mb-3">{{ __($siteSettings['home_contact_title'] ?? 'Contact & Instant Parts Enquiry') }}</h2>
                            <p class="text-white-50 small lh-lg mb-4">
                                {{ $siteSettings['home_contact_subtitle'] ?? 'Retail & Wholesale orders for Car, Bus ও Truck Spare Parts across Kolkata, West Bengal. Connect directly via Phone or WhatsApp.' }}
                            </p>

                            <div class="d-grid gap-3">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-brands fa-whatsapp fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-danger fw-semibold">WhatsApp & Contact</div>
                                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="text-white fw-bold fs-5 text-decoration-none">
                                            {{ $phoneDisplay }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-solid fa-phone fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-danger fw-semibold">Order Phone Line</div>
                                        <a href="tel:{{ $callDisplay }}" class="text-white fw-bold fs-5 text-decoration-none">
                                            {{ $callDisplay }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="rounded-circle bg-dark border border-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-solid fa-envelope fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-danger fw-semibold">Official Email & Domain</div>
                                        <a href="mailto:{{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}" class="text-white fw-bold text-decoration-none d-block">
                                            {{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}
                                        </a>
                                        <span class="small text-white-50">{{ $domainDisplay }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.08);">
                                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                        <i class="fa-solid fa-location-dot fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="small text-danger fw-semibold">Location & GST</div>
                                        <div class="text-white fw-semibold small">{{ $siteSettings['address'] ?? 'Kolkata - 700091, West Bengal' }}</div>
                                        @if(!empty($siteSettings['gst_number']))
                                            <div class="text-white-50 small">GST: {{ $siteSettings['gst_number'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                            <i class="fa-regular fa-clock text-danger me-1"></i>
                            {{ $siteSettings['working_hours'] ?? 'Mon - Sat: 9:00 AM - 8:30 PM' }}
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm h-100">
                        <h3 class="h4 fw-bold text-primary mb-2">{{ __($siteSettings['home_contact_form_title'] ?? 'Send Us a Quick Message') }}</h3>
                        <p class="text-muted small mb-4">{{ $siteSettings['home_contact_form_subtitle'] ?? 'Looking for Retail or Wholesale Car, Bus, or Truck spare parts? Write your part name or vehicle details below.' }}</p>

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
                                <label class="form-label small fw-bold">Subject / Vehicle Model (Retail or Wholesale)</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control rounded-3" placeholder="e.g. Volvo Bus / Car Spare Wholesale Order">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message / Part Requirements *</label>
                                <textarea name="message" rows="4" class="form-control rounded-3 @error('message') is-invalid @enderror" placeholder="Describe the automobile parts or service you need..." required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-da-accent px-5 py-2">
                                    <i class="fa-solid fa-paper-plane me-2"></i>{{ __('Submit Enquiry') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
