<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION') . ' — Genuine Automobile Parts & Booking')</title>
    <link rel="icon" href="{{ \App\Support\MediaStorage::url($siteSettings['logo'] ?? null, 'seed/debrup-logo.png') }}">
    <meta name="description" content="@yield('meta_description', $siteSettings['site_tagline'] ?? 'Your Complete Auto Care & Genuine Spare Parts Destination in Kolkata.')">
    @yield('meta_tags')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Custom Portal Stylesheet -->
    <link href="{{ asset('assets/css/frontend.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
        $phoneDisplay = $siteSettings['phone'] ?? '9433053668';
        $callDisplay = $siteSettings['call_number'] ?? '9432430360';
        $emailDisplay = $siteSettings['email'] ?? 'debrupautomobile@gmail.com';
        $domainDisplay = $siteSettings['domain'] ?? 'debrupautomobile.com';
        $currentLocale = app()->getLocale();
    @endphp

    <!-- TOP UTILITY STRIP -->
    <div class="top-utility-bar">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-end justify-content-md-between align-items-center gap-2">
                <div class="d-none d-md-flex flex-wrap align-items-center gap-3">
                    <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" title="WhatsApp & Contact" class="d-none d-md-inline">
                        <i class="fa-brands fa-whatsapp text-success me-1"></i> {{ $phoneDisplay }}
                    </a>
                    <a href="tel:{{ $callDisplay }}" title="Order Phone Line" class="d-none d-md-inline">
                        <i class="fa-solid fa-phone text-danger me-1"></i> {{ $callDisplay }}
                    </a>
                    <a href="mailto:{{ $emailDisplay }}" class="d-none d-md-inline">
                        <i class="fa-solid fa-envelope text-danger me-1"></i> {{ $emailDisplay }}
                    </a>
                    <span class="d-none d-xl-inline text-white-50">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $siteSettings['address'] ?? 'Kolkata, West Bengal' }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <span class="gst-pill d-none d-lg-inline-block">{{ __('Retail + Wholesale') }}</span>
                    @if(!empty($siteSettings['gst_number']))
                        <span class="gst-pill d-none d-md-inline-block">GST: {{ $siteSettings['gst_number'] }}</span>
                    @endif
                    <div class="lang-switcher-pill" aria-label="Language Switcher">
                        <a href="{{ route('language.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}">EN</a>
                        <a href="{{ route('language.switch', 'bn') }}" class="{{ $currentLocale === 'bn' ? 'active' : '' }}">বাংলা</a>
                    </div>
                    <a href="{{ route('admin.login') }}" class="fw-semibold d-none d-md-inline">
                        <i class="fa-solid fa-user-shield text-danger me-1"></i> {{ __('Admin Portal') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- STICKY MAIN NAVIGATION -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">
            <a class="brand-lockup" href="{{ route('home') }}" aria-label="{{ $siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION' }}">
                @if(!empty($siteSettings['logo']))
                    <img src="{{ \App\Support\MediaStorage::url($siteSettings['logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE' }}" class="brand-logo-img">
                @else
                    <div class="brand-icon-badge">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                @endif
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavCollapse" aria-controls="mainNavCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fa-solid fa-bars fs-4 text-primary"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavCollapse">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('Home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('About Us') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">{{ __('Products') }}</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('Categories') }}
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item fw-bold text-primary" href="{{ route('categories.index') }}">
                                    <span><i class="fa-solid fa-border-all me-2 text-danger"></i>{{ __('All Categories') }}</span>
                                    <i class="fa-solid fa-arrow-right small"></i>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            @foreach($navCategories as $cat)
                                <li>
                                    <a class="dropdown-item" href="{{ route('categories.show', $cat->slug) }}">
                                        <span><i class="{{ $cat->icon ?: 'fa-solid fa-gears' }} text-danger me-2"></i>{{ $cat->name }}</span>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $cat->active_products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">{{ __('Gallery') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">{{ __('Contact Us') }}</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-da-accent btn-sm px-3 py-2 w-100" href="{{ route('booking.create') }}">
                            <i class="fa-solid fa-calendar-check me-1"></i> {{ __('Book / Enquiry') }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER (SECTION J) -->
    <footer class="portal-footer pt-5 mt-0">
        <div class="container pb-4">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        @if(!empty($siteSettings['logo']))
                            <img src="{{ \App\Support\MediaStorage::url($siteSettings['logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE' }}" class="footer-logo-img">
                        @else
                            <div class="brand-icon-badge">
                                <i class="fa-solid fa-gears"></i>
                            </div>
                        @endif
                    </div>
                    <p class="small lh-lg mb-3">
                        {{ $siteSettings['footer_about'] ?? 'Your complete auto care and genuine spare parts destination for Volvo commercial fleets and all passenger vehicle makes.' }}
                    </p>
                    @if(!empty($siteSettings['gst_number']))
                        <div class="d-inline-block gst-pill mb-3">
                            <i class="fa-solid fa-certificate me-1"></i> GSTIN: {{ $siteSettings['gst_number'] }}
                        </div>
                    @endif
                    @php
                        $fbUrl = \App\Models\Setting::normalizeUrl($siteSettings['facebook_url'] ?? '');
                        $igUrl = \App\Models\Setting::normalizeUrl($siteSettings['instagram_url'] ?? '');
                        $ytUrl = \App\Models\Setting::normalizeUrl($siteSettings['youtube_url'] ?? '');
                        $xUrl = \App\Models\Setting::normalizeUrl($siteSettings['twitter_url'] ?? '');
                        $liUrl = \App\Models\Setting::normalizeUrl($siteSettings['linkedin_url'] ?? '');
                        $waSocialUrl = \App\Models\Setting::normalizeUrl($siteSettings['whatsapp_url'] ?? '') ?: ('https://wa.me/' . $whatsappClean);
                    @endphp
                    <div class="d-flex flex-wrap gap-2">
                        @if($fbUrl)
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="Facebook" title="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        @endif
                        @if($igUrl)
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="Instagram" title="Instagram">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        @endif
                        @if($ytUrl)
                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="YouTube" title="YouTube">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        @endif
                        @if($xUrl)
                            <a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="X (Twitter)" title="X (Twitter)">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        @endif
                        @if($liUrl)
                            <a href="{{ $liUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="LinkedIn" title="LinkedIn">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        @endif
                        <a href="{{ $waSocialUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-circle" style="width:36px;height:36px;padding:6px;" aria-label="WhatsApp" title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>{{ __('Quick Links') }}</h5>
                    <ul class="list-unstyled d-grid gap-2 small">
                        <li><a href="{{ route('home') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Home') }}</a></li>
                        <li><a href="{{ route('about') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('products.index') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Products') }}</a></li>
                        <li><a href="{{ route('categories.index') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Categories') }}</a></li>
                        <li><a href="{{ route('gallery') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Gallery') }}</a></li>
                        <li><a href="{{ route('booking.create') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Book / Enquiry') }}</a></li>
                        <li><a href="{{ route('contact.index') }}"><i class="fa-solid fa-angle-right text-danger me-2"></i>{{ __('Contact Us') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>{{ __('Product Categories') }}</h5>
                    <ul class="list-unstyled d-grid gap-2 small">
                        @foreach($navCategories->take(6) as $cat)
                            <li>
                                <a href="{{ route('categories.show', $cat->slug) }}">
                                    <i class="fa-solid fa-angle-right text-danger me-2"></i>{{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>{{ __('Contact Details') }}</h5>
                    <ul class="list-unstyled d-grid gap-2 small">
                        <li class="d-flex gap-2">
                            <i class="fa-solid fa-globe text-danger mt-1"></i>
                            <span>{{ $domainDisplay }} ({{ __('Retail + Wholesale') }})</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="fa-solid fa-location-dot text-danger mt-1"></i>
                            <span>{{ $siteSettings['address'] ?? 'Kolkata - 700091, West Bengal, India' }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="fa-brands fa-whatsapp text-success mt-1"></i>
                            <span>{{ __('WhatsApp') }} / Contact: <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="fw-bold text-white">{{ $phoneDisplay }}</a></span>
                        </li>
                        @if(!empty($callDisplay))
                            <li class="d-flex gap-2">
                                <i class="fa-solid fa-phone text-danger mt-1"></i>
                                <span>Phone: <a href="tel:{{ $callDisplay }}" class="fw-bold text-white">{{ $callDisplay }}</a></span>
                            </li>
                        @endif
                        @if(!empty($siteSettings['counter_number']))
                            <li class="d-flex gap-2">
                                <i class="fa-solid fa-headset text-danger mt-1"></i>
                                <span>Counter: <a href="tel:{{ $siteSettings['counter_number'] }}" class="text-white">{{ $siteSettings['counter_number'] }}</a></span>
                            </li>
                        @endif
                        <li class="d-flex gap-2">
                            <i class="fa-solid fa-envelope text-danger mt-1"></i>
                            <a href="mailto:{{ $emailDisplay }}">{{ $emailDisplay }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom py-3">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <div>{{ $siteSettings['footer_copyright'] ?? '© ' . date('Y') . ' DEBRUP AUTOMOBILE SOLUTION. All Rights Reserved.' }}</div>
                    <div>
                        <a href="{{ route('admin.login') }}" class="text-warning"><i class="fa-solid fa-lock me-1"></i>Admin Login</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode('Hello DEBRUP AUTOMOBILE SOLUTION, I would like to enquire about automobile spare parts.') }}"
       target="_blank" rel="noopener" class="floating-whatsapp" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp Us</span>
    </a>

    <!-- UNIVERSAL LIGHTBOX MODAL -->
    <div id="daLightbox" class="da-lightbox-backdrop" role="dialog" aria-modal="true" aria-label="Image Lightbox">
        <button id="daLightboxClose" class="da-lightbox-close" type="button" aria-label="Close">&times;</button>
        <button id="daLightboxPrev" class="da-lightbox-nav d-flex align-items-center justify-content-center" style="left:20px;" type="button" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <div class="text-center">
            <img id="daLightboxImg" class="da-lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Preview">
            <div class="mt-3 text-white">
                <div id="daLightboxCaption" class="fw-semibold"></div>
                <div id="daLightboxCounter" class="small text-warning mt-1"></div>
            </div>
        </div>
        <button id="daLightboxNext" class="da-lightbox-nav d-flex align-items-center justify-content-center" style="right:20px;" type="button" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/frontend.js') }}"></script>
    @stack('scripts')
</body>
</html>
