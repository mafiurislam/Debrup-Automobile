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
            ['name' => 'Volvo', 'type' => 'Bus & Truck', 'icon' => 'fa-solid fa-bus'],
            ['name' => 'Tata', 'type' => 'Car, Bus & Truck', 'icon' => 'fa-solid fa-truck'],
            ['name' => 'Ashok Leyland', 'type' => 'Bus & Truck', 'icon' => 'fa-solid fa-truck-front'],
            ['name' => 'Mahindra', 'type' => 'Car & Commercial', 'icon' => 'fa-solid fa-car-side'],
            ['name' => 'Maruti Suzuki', 'type' => 'Car & SUV', 'icon' => 'fa-solid fa-car'],
            ['name' => 'Hyundai', 'type' => 'Car & SUV', 'icon' => 'fa-solid fa-car'],
            ['name' => 'Toyota', 'type' => 'Car & MPV', 'icon' => 'fa-solid fa-car-rear'],
            ['name' => 'BharatBenz', 'type' => 'Heavy Truck', 'icon' => 'fa-solid fa-truck-moving'],
            ['name' => 'Eicher', 'type' => 'Bus & Truck', 'icon' => 'fa-solid fa-van-shuttle'],
            ['name' => 'Honda', 'type' => 'Sedan & SUV', 'icon' => 'fa-solid fa-car'],
            ['name' => 'Kia', 'type' => 'Car & SUV', 'icon' => 'fa-solid fa-car-side'],
            ['name' => 'Volkswagen', 'type' => 'Car & Fleet', 'icon' => 'fa-solid fa-car'],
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
                    <div class="carousel-indicators" style="bottom: 68px;">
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
                                        <div class="col-lg-9">
                                            <div class="hero-badge">
                                                <i class="fa-solid fa-shield-halved"></i>
                                                {{ $banner->badge_text ?: 'RETAIL & WHOLESALE • CAR, BUS & TRUCK SPARE PARTS' }}
                                            </div>
                                            <h1 class="hero-title">{{ $banner->title }}</h1>
                                            @if($banner->subtitle)
                                                <p class="hero-subtitle">{{ $banner->subtitle }}</p>
                                            @endif
                                            <div class="d-flex flex-wrap align-items-center gap-3">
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

        <!-- Floating Boodmo-Style Multi-Tab Search Widget -->
        <div class="container hero-search-dock">
            <div class="hero-search-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <ul class="nav search-mode-tabs gap-2" id="portalSearchTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-part-btn" data-bs-toggle="pill" data-bs-target="#tab-part-pane" type="button" role="tab">
                                <i class="fa-solid fa-magnifying-glass me-1"></i>{{ __('Search by Part / OEM') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-vehicle-btn" data-bs-toggle="pill" data-bs-target="#tab-vehicle-pane" type="button" role="tab">
                                <i class="fa-solid fa-car-side me-1"></i>{{ __('Search by Vehicle') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-order-btn" data-bs-toggle="pill" data-bs-target="#tab-order-pane" type="button" role="tab">
                                <i class="fa-brands fa-whatsapp me-1 text-success"></i>{{ __('Quick Phone / WhatsApp Order') }}
                            </button>
                        </li>
                    </ul>
                    <div class="d-none d-lg-flex align-items-center gap-2 small fw-bold text-primary">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                            <i class="fa-solid fa-store me-1"></i>{{ __('Retail + Wholesale') }}
                        </span>
                        <span class="badge bg-dark text-white rounded-pill px-3 py-2">
                            <i class="fa-solid fa-truck-fast me-1 text-danger"></i>{{ __('Car, Bus & Truck Spare Parts') }}
                        </span>
                    </div>
                </div>

                <div class="tab-content">
                    <!-- Tab 1: Search by Part / Category -->
                    <div class="tab-pane fade show active" id="tab-part-pane" role="tabpanel">
                        <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-gears me-1 text-danger"></i>{{ __('Search Automobile Part / Model') }}
                                </label>
                                <input type="text" name="search" class="form-control form-control-lg rounded-3" placeholder="e.g. Volvo Water Pump, Brake Pad, Turbo...">
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-truck me-1 text-danger"></i>{{ __('Vehicle Type') }}
                                </label>
                                <select name="vehicle_type" class="form-select form-select-lg rounded-3">
                                    <option value="">{{ __('All Vehicles (Car, Bus & Truck)') }}</option>
                                    <option value="car">{{ __('Car Spare Parts') }}</option>
                                    <option value="bus">{{ __('Bus & Coach Spare Parts') }}</option>
                                    <option value="truck">{{ __('Truck & Heavy Commercial') }}</option>
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-layer-group me-1 text-danger"></i>{{ __('Select Part Category') }}
                                </label>
                                <select name="category" class="form-select form-select-lg rounded-3">
                                    <option value="">{{ __('All Automobile Categories') }}</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}">{{ $cat->name }} ({{ $cat->active_products_count }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <button type="submit" class="btn btn-da-accent btn-lg w-100 rounded-3">
                                    <i class="fa-solid fa-search me-1"></i>{{ __('Find Spare Parts') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tab 2: Search by Vehicle Maker -->
                    <div class="tab-pane fade" id="tab-vehicle-pane" role="tabpanel">
                        <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-car-bus me-1 text-danger"></i>{{ __('Vehicle Type') }}
                                </label>
                                <select name="vehicle_type" class="form-select form-select-lg rounded-3">
                                    <option value="">{{ __('All Vehicles (Car, Bus & Truck)') }}</option>
                                    <option value="car">{{ __('Car Spare Parts') }}</option>
                                    <option value="bus">{{ __('Bus & Coach Spare Parts') }}</option>
                                    <option value="truck">{{ __('Truck & Heavy Commercial') }}</option>
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-industry me-1 text-danger"></i>{{ __('Select Vehicle Maker') }}
                                </label>
                                <select name="maker" class="form-select form-select-lg rounded-3">
                                    <option value="">{{ __('All Vehicle Makers') }}</option>
                                    @foreach($popularMakers as $mk)
                                        <option value="{{ $mk['name'] }}">{{ $mk['name'] }} ({{ $mk['type'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-wrench me-1 text-danger"></i>Model / Part Name
                                </label>
                                <input type="text" name="search" class="form-control form-control-lg rounded-3" placeholder="e.g. B9R, Swift, Innova, Brake, Alternator...">
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <button type="submit" class="btn btn-da-royal btn-lg w-100 rounded-3">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tab 3: Quick Phone & WhatsApp Order -->
                    <div class="tab-pane fade" id="tab-order-pane" role="tabpanel">
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-5 col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-primary mb-1">
                                    <i class="fa-solid fa-clipboard-list me-1 text-danger"></i>Vehicle Model / Part Name / Qty (Retail or Wholesale)
                                </label>
                                <input type="text" id="quickWaPartInput" class="form-control form-control-lg rounded-3" placeholder="e.g. Volvo B9R Coolant Pump x2 / Tata Car Brake Pad">
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <button type="button" id="quickWaOrderBtn" data-wa-number="{{ $whatsappClean }}" class="btn btn-da-whatsapp btn-lg w-100 rounded-3">
                                    <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp: {{ $phoneDisplay }}
                                </button>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <a href="tel:{{ $callDisplay }}" class="btn btn-da-royal btn-lg w-100 rounded-3">
                                    <i class="fa-solid fa-phone me-1"></i>{{ $callDisplay }}
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <a href="{{ route('booking.create') }}" class="btn btn-da-accent btn-lg w-100 rounded-3">
                                    <i class="fa-solid fa-calendar-check me-1"></i>Form
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION B: SEARCH BY CATEGORY (Boodmo-Style Visual Directory)
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-layer-group"></i> {{ __('Search by Category') }}</span>
                    <h2 class="section-title mb-0">{{ __('Browse Genuine Car, Bus & Truck Parts') }}</h2>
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

            <div class="row g-4">
                @foreach($categories as $category)
                    <div class="col-lg-4 col-md-6">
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
         SECTION C: CURRENT OFFERS & RETAIL / WHOLESALE DEALS (Boodmo Reference)
         ================================================================ --}}
    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-tags"></i> {{ __('Retail + Wholesale') }}</span>
                    <h2 class="section-title mb-0">{{ __('Current Offers & Retail / Wholesale Deals') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode('Hello DEBRUP AUTOMOBILE SOLUTION, please share Retail/Wholesale price quote.') }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp px-4">
                    <i class="fa-brands fa-whatsapp me-2"></i>Get Wholesale Quote ({{ $phoneDisplay }})
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="offer-portal-card offer-dark">
                        <span class="badge bg-danger rounded-pill px-3 py-2 mb-3">WHOLESALE DESK</span>
                        <h3 class="h5 fw-extrabold text-white mb-2">Bulk Garage & Fleet Discounts</h3>
                        <p class="small text-white-50 lh-lg mb-4">Special wholesale pricing with GST invoice ({{ $siteSettings['gst_number'] ?? '19EKVPS99451Z2' }}) for mechanics, workshops, and spare shops across West Bengal.</p>
                        <a href="tel:{{ $callDisplay }}" class="btn btn-da-accent btn-sm w-100">
                            <i class="fa-solid fa-phone me-1"></i>Call Wholesale: {{ $callDisplay }}
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="offer-portal-card">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">RETAIL COUNTER</span>
                        <h3 class="h5 fw-bold text-primary mb-2">Single-Piece Car & SUV Spares</h3>
                        <p class="small text-muted lh-lg mb-4">Direct Kolkata counter pickup and quick dispatch for passenger cars, SUVs, brake pads, filters, alternators & AC compressors.</p>
                        <a href="{{ route('products.index', ['vehicle_type' => 'car']) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold">
                            <i class="fa-solid fa-car me-1"></i>Browse Car Spares
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="offer-portal-card">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">BUS & TRUCK</span>
                        <h3 class="h5 fw-bold text-primary mb-2">Volvo & Heavy Fleet Express</h3>
                        <p class="small text-muted lh-lg mb-4">Genuine Volvo B7R/B9R/B11R/FM/FH bus & truck water pumps, turbos, air bellows & clutch kits ready for dispatch.</p>
                        <a href="{{ route('products.index', ['maker' => 'Volvo']) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold">
                            <i class="fa-solid fa-bus me-1"></i>Volvo Bus & Truck Parts
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="offer-portal-card">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-3">INSTANT ORDER</span>
                        <h3 class="h5 fw-bold text-primary mb-2">Order via Phone & WhatsApp</h3>
                        <p class="small text-muted lh-lg mb-4">Share your part photo or vehicle model on WhatsApp ({{ $phoneDisplay }}) or call {{ $callDisplay }} for immediate availability check.</p>
                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp btn-sm w-100">
                            <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp {{ $phoneDisplay }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION D: SEARCH BY VEHICLE TYPE & POPULAR MAKERS (Car, Bus & Truck)
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-car-burst"></i> {{ __('Car, Bus & Truck Spare Parts') }}</span>
                <h2 class="section-title">{{ __('Search by Vehicle Type & Popular Makers') }}</h2>
                <p class="text-muted small mx-auto" style="max-width: 650px;">Select your vehicle category or maker below to explore OEM and aftermarket spare parts available for Retail & Wholesale in Kolkata, West Bengal.</p>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <!-- Vehicle Segments Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'car']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none">
                        <div class="maker-badge-icon mb-0 flex-shrink-0"><i class="fa-solid fa-car"></i></div>
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Car Spare Parts') }}</div>
                            <div class="small text-muted">Hatchback, Sedan, SUV & MPV Spares</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'bus']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none">
                        <div class="maker-badge-icon mb-0 flex-shrink-0"><i class="fa-solid fa-bus"></i></div>
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Bus & Coach Spare Parts') }}</div>
                            <div class="small text-muted">Volvo B7R / B9R / B11R, Luxury & City Bus</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('products.index', ['vehicle_type' => 'truck']) }}" class="offer-portal-card d-flex align-items-center gap-3 text-decoration-none">
                        <div class="maker-badge-icon mb-0 flex-shrink-0"><i class="fa-solid fa-truck-moving"></i></div>
                        <div>
                            <div class="fw-extrabold text-primary">{{ __('Truck & Heavy Commercial') }}</div>
                            <div class="small text-muted">Heavy Haulers, Tippers & Fleet Trucks</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Popular Makers Grid (Boodmo Reference) -->
            <div class="row g-3">
                @foreach($popularMakers as $maker)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                        <a href="{{ route('products.index', ['maker' => $maker['name']]) }}" class="maker-card">
                            <div class="maker-badge-icon">
                                <i class="{{ $maker['icon'] }}"></i>
                            </div>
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
                    <span class="section-kicker"><i class="fa-solid fa-star"></i> {{ __('Top Highlights') }}</span>
                    <h2 class="section-title mb-0">{{ __('Featured Automobile Products') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-da-royal">
                    {{ __('Explore All Products') }} <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($featuredProducts as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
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
                    <span class="section-kicker"><i class="fa-solid fa-bolt"></i> {{ __('Fresh Inventory') }}</span>
                    <h2 class="section-title mb-0">{{ __('Latest Arrivals') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    {{ __('View Latest Stock') }} <i class="fa-solid fa-arrow-right ms-1"></i>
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
         SECTION G: POPULAR PRODUCTS (Black + Red Showcase Band)
         ================================================================ --}}
    <section class="section-pad section-navy-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-fire"></i> {{ __('Most Demanded') }}</span>
                    <h2 class="section-title mb-0">{{ __('Popular Spare Parts & Assemblies') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn btn-da-accent">
                    {{ __('Browse Popular Parts') }} <i class="fa-solid fa-arrow-right ms-1"></i>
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
         SECTION H: BRANDS WE TRUST & OEM VS AFTERMARKET (Boodmo Reference)
         ================================================================ --}}
    <section class="section-pad section-light-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-award"></i> {{ __('Brands We Trust') }}</span>
                    <h2 class="section-title mb-0">{{ __('OEM & Quality Aftermarket Parts') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('booking.create') }}" class="btn btn-da-accent">
                    <i class="fa-solid fa-clipboard-check me-1"></i>Request Specific Brand Part
                </a>
            </div>

            <div class="row g-3 mb-4">
                @foreach($trustedBrands as $brand)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                        <a href="{{ route('products.index', ['search' => $brand['name']]) }}" class="brand-trust-tile">
                            <span class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;">
                                <i class="fa-solid fa-check-double small"></i>
                            </span>
                            <div class="lh-sm">
                                <div>{{ $brand['name'] }}</div>
                                <div class="text-muted fw-normal" style="font-size:0.72rem;">{{ $brand['tag'] }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="offer-portal-card">
                        <h3 class="h5 fw-bold text-primary mb-2"><i class="fa-solid fa-shield-halved text-danger me-2"></i>100% Genuine OEM Spare Parts</h3>
                        <p class="small text-muted mb-0 lh-lg">Factory-spec replacement parts for Volvo buses, commercial trucks, and multi-brand cars with verified part numbers and GST billing.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="offer-portal-card">
                        <h3 class="h5 fw-bold text-primary mb-2"><i class="fa-solid fa-boxes-packing text-danger me-2"></i>Trusted Quality Aftermarket (Retail + Wholesale)</h3>
                        <p class="small text-muted mb-0 lh-lg">Budget-friendly, high-durability aftermarket parts from leading Tier-1 manufacturers—available in single retail units and bulk wholesale cartons.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION I: WELCOME TO DEBRUP AUTOMOBILE SOLUTION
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
                                <div class="small text-muted fw-semibold">{{ $domainDisplay }} • Kolkata</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="section-kicker"><i class="fa-solid fa-car-burst"></i> {{ __('About Our Portal') }}</span>
                    <h2 class="section-title">{{ $siteSettings['about_title'] ?? 'Welcome to DEBRUP AUTOMOBILE SOLUTION' }}</h2>
                    <div class="section-accent-bar mb-3"></div>
                    <p class="fw-semibold text-primary fs-6 mb-3">
                        {{ $siteSettings['about_subtitle'] ?? 'Retail & Wholesale Hub for Car, Bus ও Truck Spare Parts in Kolkata, West Bengal.' }}
                    </p>
                    <p class="text-muted lh-lg mb-4">
                        {!! nl2br(e(Str::limit($siteSettings['about_content'] ?? '', 430))) !!}
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #FEF2F2; border: 1px solid #FECACA;">
                                <div class="fs-4 fw-extrabold text-danger">{{ $siteSettings['about_parts_count'] ?? '2500+' }}</div>
                                <div class="small fw-semibold text-muted">Genuine Parts</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #111318; border: 1px solid #27272A;">
                                <div class="fs-4 fw-extrabold text-white">{{ $siteSettings['about_clients_count'] ?? '1200+' }}</div>
                                <div class="small fw-semibold text-white-50">Happy Clients</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 text-center" style="background: #F0FDF4; border: 1px solid #BBF7D0;">
                                <div class="fs-4 fw-extrabold text-success">100%</div>
                                <div class="small fw-semibold text-muted">Retail & Wholesale</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('about') }}" class="btn btn-da-royal">
                            <i class="fa-solid fa-circle-info me-2"></i>{{ __('Learn More') }}
                        </a>
                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp px-4">
                            <i class="fa-brands fa-whatsapp me-2"></i>{{ __('WhatsApp Counter') }} ({{ $phoneDisplay }})
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION J: PRODUCT & WORKSHOP GALLERY (With Lightbox)
         ================================================================ --}}
    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="section-kicker"><i class="fa-solid fa-camera-retro"></i> {{ __('Visual Showcase') }}</span>
                    <h2 class="section-title mb-0">{{ __('Product & Workshop Gallery') }}</h2>
                    <div class="section-accent-bar"></div>
                </div>
                <a href="{{ route('gallery') }}" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    {{ __('Open Full Gallery') }} <i class="fa-solid fa-images ms-1"></i>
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
                                    <span class="badge bg-danger text-white align-self-start mb-1" style="font-size:0.68rem;">{{ $item->category_label }}</span>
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
         SECTION K: WHY CHOOSE US
         ================================================================ --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-thumbs-up"></i> {{ __('Our Promise') }}</span>
                <h2 class="section-title">{{ __('Why Choose DEBRUP AUTOMOBILE SOLUTION?') }}</h2>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #111318, #B91C1C);">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Car, Bus & Truck Experts</h3>
                        <p class="small text-muted mb-0 lh-lg">Complete mechanical, electrical diagnostics, AC repair & genuine spare parts for Volvo buses, commercial trucks, and passenger cars.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #DC2626, #991B1B);">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Retail + Wholesale Pricing</h3>
                        <p class="small text-muted mb-0 lh-lg">100% authentic, GST-billed OEM & quality aftermarket spares available for single retail buyers and bulk wholesale orders.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #07080C, #374151);">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Phone & WhatsApp Order</h3>
                        <p class="small text-muted mb-0 lh-lg">Instant part confirmation & order booking via Phone ({{ $callDisplay }}), WhatsApp ({{ $phoneDisplay }}), or online enquiry form.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <div class="why-icon-circle" style="background: linear-gradient(135deg, #16A34A, #22C55E);">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3 class="h5 fw-bold text-primary mb-2">Kolkata Dispatch & Support</h3>
                        <p class="small text-muted mb-0 lh-lg">Fast counter pickup in Kolkata, West Bengal and contract-based fleet maintenance across Eastern India.</p>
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
                                <i class="fa-solid fa-phone-volume me-1"></i> {{ __('Order via Phone & WhatsApp') }}
                            </span>
                            <h2 class="h3 fw-extrabold text-white mb-3">{{ __('Contact & Instant Parts Enquiry') }}</h2>
                            <p class="text-white-50 small lh-lg mb-4">
                                Retail & Wholesale orders for Car, Bus ও Truck Spare Parts across Kolkata, West Bengal. Connect directly via Phone or WhatsApp.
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
                        <h3 class="h4 fw-bold text-primary mb-2">{{ __('Send Us a Quick Message') }}</h3>
                        <p class="text-muted small mb-4">Looking for Retail or Wholesale Car, Bus, or Truck spare parts? Write your part name or vehicle details below.</p>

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
