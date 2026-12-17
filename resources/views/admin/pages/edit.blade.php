@extends('layouts.admin')

@section('title', 'Edit ' . $currentPage['label'] . ' — Website Studio')
@section('page_title', $currentPage['label'] . ' — Section Editor')
@section('page_subtitle', $currentPage['description'])

@section('content')
    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Please fix the following errors:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TOP PAGE SWITCHER BAR -->
    <div class="admin-card p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="page-studio-pills">
                @foreach($pages as $slug => $meta)
                    <a href="{{ route('admin.pages.edit', $slug) }}"
                       class="page-studio-pill {{ $page === $slug ? 'active' : '' }}">
                        <i class="{{ $meta['icon'] }}"></i>
                        <span>{{ $meta['label'] }}</span>
                    </a>
                @endforeach
            </div>
            <a href="{{ url($currentPage['preview_url']) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Preview {{ $currentPage['label'] }}
            </a>
        </div>
    </div>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4 align-items-start">
            <!-- LEFT STICKY SECTION SELECTOR -->
            <div class="col-lg-3">
                <div class="section-nav-card sticky-top" style="top: 86px;">
                    <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
                        <span class="small fw-extrabold text-uppercase text-muted">
                            <i class="fa-solid fa-list-ul text-danger me-1"></i>Sections ({{ count($currentPage['sections']) }})
                        </span>
                        <button type="button" id="showAllSectionsBtn" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold small d-none">
                            Show All
                        </button>
                    </div>

                    <div class="d-grid gap-1" id="sectionSelectorNav">
                        @foreach($currentPage['sections'] as $sIdx => $sec)
                            <a href="#{{ $sec['id'] }}"
                               data-section-target="{{ $sec['id'] }}"
                               class="section-nav-item {{ $sIdx === 0 ? 'active' : '' }}">
                                <i class="{{ $sec['icon'] }}"></i>
                                <span>{{ $sec['title'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-3 pt-3 border-top d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold rounded-3 py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Save All Sections
                        </button>
                        <div class="small text-muted text-center">Click any section above to jump or focus directly.</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SECTION-BY-SECTION EDITOR CARDS -->
            <div class="col-lg-9 d-grid gap-4">

                @if($page === 'header-footer')
                    <!-- SECTION 1: BRANDING & LOGO -->
                    <div id="sec-branding" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-image"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Header Logo &amp; Business Identity</h2>
                                    <div class="small text-muted">Upload your JPG/PNG/WEBP logo and configure business name &amp; domain</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box p-3 text-center">
                                    <img id="previewLogoImg"
                                         src="{{ \App\Support\MediaStorage::url($settings['logo'] ?? null, 'seed/debrup-logo.png') }}"
                                         alt="Website Logo"
                                         style="max-height: 76px; width: auto; margin: 0 auto; object-fit: contain;">
                                    <div class="small text-muted mt-2">Current Header &amp; Footer Logo</div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Upload Custom Logo (JPG, PNG, WEBP)</label>
                                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" data-preview-target="previewLogoImg" class="form-control mb-2">
                                @if(!empty($settings['logo']))
                                    <div class="form-check small">
                                        <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogoCheck">
                                        <label class="form-check-label text-danger fw-semibold" for="removeLogoCheck">Remove uploaded logo</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Full Business Name *</label>
                                <input type="text" name="settings[site_name]" value="{{ $settings['site_name'] ?? '' }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Short Brand Name</label>
                                <input type="text" name="settings[site_short_name]" value="{{ $settings['site_short_name'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Website Domain Display</label>
                                <input type="text" name="settings[domain]" value="{{ $settings['domain'] ?? 'debrupautomobile.com' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Header / Meta Tagline</label>
                                <input type="text" name="settings[site_tagline]" value="{{ $settings['site_tagline'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: CONTACT, PHONE & WHATSAPP -->
                    <div id="sec-contact-info" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-brands fa-whatsapp"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Phone, WhatsApp, Address &amp; GST</h2>
                                    <div class="small text-muted">Used in Top Bar, Footer, WhatsApp Booking Confirmations &amp; Contact Page</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">WhatsApp Number (with 91) *</label>
                                <input type="text" name="settings[whatsapp_number]" value="{{ $settings['whatsapp_number'] ?? '' }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Primary Display Phone *</label>
                                <input type="text" name="settings[phone]" value="{{ $settings['phone'] ?? '' }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Order Call Line</label>
                                <input type="text" name="settings[call_number]" value="{{ $settings['call_number'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Counter Number</label>
                                <input type="text" name="settings[counter_number]" value="{{ $settings['counter_number'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Official Email *</label>
                                <input type="email" name="settings[email]" value="{{ $settings['email'] ?? '' }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">GST Number</label>
                                <input type="text" name="settings[gst_number]" value="{{ $settings['gst_number'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Showroom / Counter Address</label>
                                <input type="text" name="settings[address]" value="{{ $settings['address'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Working Hours</label>
                                <input type="text" name="settings[working_hours]" value="{{ $settings['working_hours'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: SOCIAL MEDIA LINKS -->
                    <div id="sec-social-links" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-share-nodes"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Social Media Links</h2>
                                    <div class="small text-muted">Active links automatically appear in the Website Footer &amp; Contact Page</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-facebook text-primary me-1"></i>Facebook URL</label>
                                <input type="text" name="settings[facebook_url]" value="{{ ($settings['facebook_url'] ?? '') === '#' ? '' : ($settings['facebook_url'] ?? '') }}" class="form-control" placeholder="https://facebook.com/yourpage">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-instagram text-danger me-1"></i>Instagram URL</label>
                                <input type="text" name="settings[instagram_url]" value="{{ ($settings['instagram_url'] ?? '') === '#' ? '' : ($settings['instagram_url'] ?? '') }}" class="form-control" placeholder="https://instagram.com/yourprofile">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-youtube text-danger me-1"></i>YouTube URL</label>
                                <input type="text" name="settings[youtube_url]" value="{{ ($settings['youtube_url'] ?? '') === '#' ? '' : ($settings['youtube_url'] ?? '') }}" class="form-control" placeholder="https://youtube.com/@yourchannel">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-x-twitter text-dark me-1"></i>X (Twitter) URL</label>
                                <input type="text" name="settings[twitter_url]" value="{{ $settings['twitter_url'] ?? '' }}" class="form-control" placeholder="https://x.com/yourhandle">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-linkedin text-primary me-1"></i>LinkedIn URL</label>
                                <input type="text" name="settings[linkedin_url]" value="{{ $settings['linkedin_url'] ?? '' }}" class="form-control" placeholder="https://linkedin.com/company/...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small"><i class="fa-brands fa-whatsapp text-success me-1"></i>Custom WhatsApp Link (Optional)</label>
                                <input type="text" name="settings[whatsapp_url]" value="{{ $settings['whatsapp_url'] ?? '' }}" class="form-control" placeholder="Auto-generated from WhatsApp number">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: FOOTER -->
                    <div id="sec-footer" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-shoe-prints"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Footer Description &amp; Copyright</h2>
                                    <div class="small text-muted">Shown at the bottom of every website page</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Footer Short Description</label>
                                <textarea name="settings[footer_about]" rows="3" class="form-control">{{ $settings['footer_about'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Copyright Text</label>
                                <input type="text" name="settings[footer_copyright]" value="{{ $settings['footer_copyright'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>
                @endif

                @if($page === 'home')
                    <!-- SECTION 1: HERO BANNERS -->
                    <div id="sec-home-banners" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-panorama"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Homepage Hero Banner Slides ({{ $banners->count() }})</h2>
                                    <div class="small text-muted">Manage slider background images, headlines, badges, and call-to-action buttons</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i>Add New Slide
                            </a>
                        </div>

                        <div class="row g-3">
                            @forelse($banners as $banner)
                                <div class="col-md-4">
                                    <div class="border rounded-4 overflow-hidden bg-light h-100 d-flex flex-column">
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" style="height: 115px; width: 100%; object-fit: cover;">
                                        <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="fw-bold small text-primary text-truncate">{{ $banner->title }}</div>
                                                <div class="text-muted mb-2" style="font-size: 0.74rem;">{{ Str::limit($banner->subtitle, 60) }}</div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ $banner->is_active ? 'Active' : 'Hidden' }}</span>
                                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-xs btn-outline-primary btn-sm rounded-pill px-3">
                                                    <i class="fa-solid fa-pen me-1"></i>Edit Slide
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-3 text-muted small">No banners yet. Click Add New Slide above.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- SECTION 2: CATEGORIES & MAKERS -->
                    <div id="sec-home-categories" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-layer-group"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Categories &amp; Vehicle Makers Headings</h2>
                                    <div class="small text-muted">Edit section titles or manage your {{ $categories->count() }} active categories</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                Manage Categories ({{ $categories->count() }})
                            </a>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Category Section Badge</label>
                                <input type="text" name="settings[home_cat_kicker]" value="{{ $settings['home_cat_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Category Section Heading</label>
                                <input type="text" name="settings[home_cat_title]" value="{{ $settings['home_cat_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Vehicle Makers Badge</label>
                                <input type="text" name="settings[home_makers_kicker]" value="{{ $settings['home_makers_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Vehicle Makers Heading</label>
                                <input type="text" name="settings[home_makers_title]" value="{{ $settings['home_makers_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Vehicle Makers Subtitle</label>
                                <input type="text" name="settings[home_makers_subtitle]" value="{{ $settings['home_makers_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: FEATURED & LATEST PRODUCTS TITLES -->
                    <div id="sec-home-products" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-boxes-stacked"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Featured &amp; Latest Products Sections</h2>
                                    <div class="small text-muted">Customize product showcase titles ({{ $activeProductsCount }} active products)</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                Manage Products
                            </a>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Featured Section Badge</label>
                                <input type="text" name="settings[home_featured_kicker]" value="{{ $settings['home_featured_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Featured Section Heading</label>
                                <input type="text" name="settings[home_featured_title]" value="{{ $settings['home_featured_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Latest Arrivals Badge</label>
                                <input type="text" name="settings[home_latest_kicker]" value="{{ $settings['home_latest_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Latest Arrivals Heading</label>
                                <input type="text" name="settings[home_latest_title]" value="{{ $settings['home_latest_title'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: WHY CHOOSE US -->
                    <div id="sec-home-why" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-thumbs-up"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Why Choose Us (4 Feature Cards)</h2>
                                    <div class="small text-muted">Edit the promise heading and all 4 highlight cards on the homepage</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Section Badge</label>
                                <input type="text" name="settings[home_why_kicker]" value="{{ $settings['home_why_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Section Heading</label>
                                <input type="text" name="settings[home_why_title]" value="{{ $settings['home_why_title'] ?? '' }}" class="form-control">
                            </div>
                            @for($w = 1; $w <= 4; $w++)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-4 border bg-light h-100">
                                        <div class="small fw-extrabold text-danger mb-2">Card #{{ $w }}</div>
                                        <input type="text" name="settings[why_{{ $w }}_title]" value="{{ $settings['why_' . $w . '_title'] ?? '' }}" class="form-control form-control-sm fw-bold mb-2" placeholder="Card Title">
                                        <textarea name="settings[why_{{ $w }}_desc]" rows="2" class="form-control form-control-sm" placeholder="Card Description">{{ $settings['why_' . $w . '_desc'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- SECTION 5: HOMEPAGE CONTACT -->
                    <div id="sec-home-contact" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-envelope"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Homepage Contact &amp; Enquiry Section</h2>
                                    <div class="small text-muted">Edit the contact card and quick enquiry form headings at the bottom of Home</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Left Card Badge</label>
                                <input type="text" name="settings[home_contact_badge]" value="{{ $settings['home_contact_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Left Card Heading</label>
                                <input type="text" name="settings[home_contact_title]" value="{{ $settings['home_contact_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Left Card Description</label>
                                <textarea name="settings[home_contact_subtitle]" rows="2" class="form-control">{{ $settings['home_contact_subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Form Heading</label>
                                <input type="text" name="settings[home_contact_form_title]" value="{{ $settings['home_contact_form_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Form Subtitle</label>
                                <input type="text" name="settings[home_contact_form_subtitle]" value="{{ $settings['home_contact_form_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>
                @endif

                @if($page === 'about')
                    <!-- SECTION 1: ABOUT BANNER -->
                    <div id="sec-about-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-panorama"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">About Page Banner</h2>
                                    <div class="small text-muted">Top banner image, badge, title &amp; subtitle for /about</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewAboutBanner" src="{{ \App\Support\MediaStorage::url($settings['about_banner_image'] ?? null, 'seed/debrup-brand-banner.jpg') }}" alt="About Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Banner Background Image</label>
                                <input type="file" name="about_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewAboutBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Banner Badge</label>
                                <input type="text" name="settings[about_banner_badge]" value="{{ $settings['about_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Title</label>
                                <input type="text" name="settings[about_banner_title]" value="{{ $settings['about_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Subtitle</label>
                                <input type="text" name="settings[about_banner_subtitle]" value="{{ $settings['about_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: WELCOME STORY & IMAGE -->
                    <div id="sec-about-story" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-book-open"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Welcome Story, Brand Image &amp; Stats</h2>
                                    <div class="small text-muted">Main company story and visual card shown on the About Us page</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewAboutMain" src="{{ \App\Support\MediaStorage::url($settings['about_image'] ?? null, 'seed/debrup-brand-banner.jpg') }}" alt="About Section Image">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Upload About Showcase Image</label>
                                <input type="file" name="about_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewAboutMain" class="form-control mb-2">
                                <label class="form-label fw-bold small">Welcome Title</label>
                                <input type="text" name="settings[about_title]" value="{{ $settings['about_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Welcome Subtitle</label>
                                <input type="text" name="settings[about_subtitle]" value="{{ $settings['about_subtitle'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Full About Story Content</label>
                                <textarea name="settings[about_content]" rows="5" class="form-control">{{ $settings['about_content'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Years Experience</label>
                                <input type="text" name="settings[about_years]" value="{{ $settings['about_years'] ?? '15+' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Genuine Parts Count</label>
                                <input type="text" name="settings[about_parts_count]" value="{{ $settings['about_parts_count'] ?? '2500+' }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Happy Clients Count</label>
                                <input type="text" name="settings[about_clients_count]" value="{{ $settings['about_clients_count'] ?? '1200+' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: CORE EXPERTISE -->
                    <div id="sec-about-expertise" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-gears"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Core Expertise Section</h2>
                                    <div class="small text-muted">Section badge and main heading above the 6 service cards</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold small">Expertise Badge</label>
                                <input type="text" name="settings[about_expertise_kicker]" value="{{ $settings['about_expertise_kicker'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-bold small">Expertise Section Heading</label>
                                <input type="text" name="settings[about_expertise_title]" value="{{ $settings['about_expertise_title'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>
                @endif

                @if($page === 'products')
                    <!-- SECTION 1: PRODUCTS BANNER -->
                    <div id="sec-products-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-panorama"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Products Page Banner</h2>
                                    <div class="small text-muted">Customize the top banner displayed on /products</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewProductsBanner" src="{{ \App\Support\MediaStorage::url($settings['products_banner_image'] ?? null, 'seed/hero-engine-studio.jpg') }}" alt="Products Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Banner Background Image</label>
                                <input type="file" name="products_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewProductsBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Banner Badge</label>
                                <input type="text" name="settings[products_banner_badge]" value="{{ $settings['products_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Title</label>
                                <input type="text" name="settings[products_banner_title]" value="{{ $settings['products_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Subtitle</label>
                                <input type="text" name="settings[products_banner_subtitle]" value="{{ $settings['products_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: PRODUCTS CATALOG QUICK ACCESS -->
                    <div id="sec-products-catalog" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-boxes-stacked"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Spare Parts Inventory ({{ $productsCount }} Total / {{ $activeProductsCount }} Active)</h2>
                                    <div class="small text-muted">Upload 5+ photos, demo videos, 3 card description points, quantity &amp; pricing</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i>Add New Spare Part
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                                <i class="fa-solid fa-list me-1"></i>Manage All Products
                            </a>
                        </div>
                    </div>
                @endif

                @if($page === 'categories')
                    <!-- SECTION 1: CATEGORIES BANNER -->
                    <div id="sec-categories-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-panorama"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Categories Page Banner</h2>
                                    <div class="small text-muted">Customize the top banner displayed on /categories</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewCategoriesBanner" src="{{ \App\Support\MediaStorage::url($settings['categories_banner_image'] ?? null, 'seed/hero-truck-fleet.jpg') }}" alt="Categories Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Banner Background Image</label>
                                <input type="file" name="categories_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewCategoriesBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Banner Badge</label>
                                <input type="text" name="settings[categories_banner_badge]" value="{{ $settings['categories_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Title</label>
                                <input type="text" name="settings[categories_banner_title]" value="{{ $settings['categories_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Subtitle</label>
                                <input type="text" name="settings[categories_banner_subtitle]" value="{{ $settings['categories_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: CATEGORIES OVERVIEW -->
                    <div id="sec-categories-list" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-layer-group"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Categories ({{ $categories->count() }})</h2>
                                    <div class="small text-muted">Click Edit on any category to change its photo, name, or icon</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i>Add Category
                            </a>
                        </div>
                        <div class="row g-3">
                            @foreach($categories as $cat)
                                <div class="col-md-4 col-sm-6">
                                    <div class="border rounded-4 overflow-hidden bg-light h-100">
                                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" style="height: 100px; width: 100%; object-fit: cover;">
                                        <div class="p-3 d-flex justify-content-between align-items-center gap-2">
                                            <div class="min-w-0">
                                                <div class="fw-bold small text-truncate">{{ $cat->name }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $cat->products_count }} parts</div>
                                            </div>
                                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary rounded-pill">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($page === 'gallery')
                    <!-- SECTION 1: GALLERY BANNER -->
                    <div id="sec-gallery-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-panorama"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Gallery Page Banner</h2>
                                    <div class="small text-muted">Customize the top banner displayed on /gallery</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewGalleryBanner" src="{{ \App\Support\MediaStorage::url($settings['gallery_banner_image'] ?? null, 'seed/part-workshop-1.jpg') }}" alt="Gallery Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Banner Background Image</label>
                                <input type="file" name="gallery_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewGalleryBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Banner Badge</label>
                                <input type="text" name="settings[gallery_banner_badge]" value="{{ $settings['gallery_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Title</label>
                                <input type="text" name="settings[gallery_banner_title]" value="{{ $settings['gallery_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Banner Subtitle</label>
                                <input type="text" name="settings[gallery_banner_subtitle]" value="{{ $settings['gallery_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: GALLERY ITEMS -->
                    <div id="sec-gallery-items" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-camera-retro"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Gallery Photos</h2>
                                    <div class="small text-muted">Upload or update workshop &amp; automobile gallery images</div>
                                </div>
                            </div>
                            <a href="{{ route('admin.galleries.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i>Upload Photo
                            </a>
                        </div>
                        <div class="row g-3">
                            @foreach($galleries as $gal)
                                <div class="col-md-3 col-6">
                                    <div class="border rounded-4 overflow-hidden bg-light h-100">
                                        <img src="{{ $gal->image_url }}" alt="{{ $gal->title }}" style="height: 95px; width: 100%; object-fit: cover;">
                                        <div class="p-2 d-flex justify-content-between align-items-center gap-1">
                                            <span class="small fw-semibold text-truncate">{{ $gal->title }}</span>
                                            <a href="{{ route('admin.galleries.edit', $gal) }}" class="btn btn-xs btn-outline-primary btn-sm rounded-pill py-0 px-2">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($page === 'booking-contact')
                    <!-- SECTION 1: BOOKING PAGE BANNER -->
                    <div id="sec-booking-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-calendar-check"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Booking Page Banner</h2>
                                    <div class="small text-muted">Shown above the product booking &amp; WhatsApp confirmation page (/booking)</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewBookingBanner" src="{{ \App\Support\MediaStorage::url($settings['booking_banner_image'] ?? null, 'seed/volvo-engine-real.jpg') }}" alt="Booking Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Booking Banner Image</label>
                                <input type="file" name="booking_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewBookingBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Booking Banner Badge</label>
                                <input type="text" name="settings[booking_banner_badge]" value="{{ $settings['booking_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Booking Banner Title</label>
                                <input type="text" name="settings[booking_banner_title]" value="{{ $settings['booking_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Booking Banner Subtitle</label>
                                <input type="text" name="settings[booking_banner_subtitle]" value="{{ $settings['booking_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: CONTACT PAGE BANNER -->
                    <div id="sec-contact-banner" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-phone-volume"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Contact Us Page Banner</h2>
                                    <div class="small text-muted">Top banner for /contact</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <div class="live-preview-img-box">
                                    <img id="previewContactBanner" src="{{ \App\Support\MediaStorage::url($settings['contact_banner_image'] ?? null, 'seed/hero-bus-highway.jpg') }}" alt="Contact Banner">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small">Contact Banner Image</label>
                                <input type="file" name="contact_banner_image" accept="image/jpeg,image/png,image/webp" data-preview-target="previewContactBanner" class="form-control mb-2">
                                <label class="form-label fw-bold small">Contact Banner Badge</label>
                                <input type="text" name="settings[contact_banner_badge]" value="{{ $settings['contact_banner_badge'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Contact Banner Title</label>
                                <input type="text" name="settings[contact_banner_title]" value="{{ $settings['contact_banner_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Contact Banner Subtitle</label>
                                <input type="text" name="settings[contact_banner_subtitle]" value="{{ $settings['contact_banner_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: CONTACT FORM & COUNTER HEADINGS -->
                    <div id="sec-contact-headings" class="section-editor-card">
                        <div class="section-editor-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="section-icon-badge"><i class="fa-solid fa-envelope-open-text"></i></div>
                                <div>
                                    <h2 class="h6 mb-0 text-primary">Contact Form &amp; Counter Headings</h2>
                                    <div class="small text-muted">Headings shown on the Contact Us enquiry form and counter card</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Enquiry Form Title</label>
                                <input type="text" name="settings[contact_form_title]" value="{{ $settings['contact_form_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Visit Counter Card Title</label>
                                <input type="text" name="settings[contact_counter_title]" value="{{ $settings['contact_counter_title'] ?? '' }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Enquiry Form Subtitle</label>
                                <input type="text" name="settings[contact_form_subtitle]" value="{{ $settings['contact_form_subtitle'] ?? '' }}" class="form-control">
                            </div>
                        </div>
                    </div>
                @endif

                <!-- STICKY SAVE BAR -->
                <div class="admin-card p-3 d-flex flex-wrap justify-content-between align-items-center gap-3 sticky-bottom" style="bottom: 14px; z-index: 1010; border-top: 3px solid #DC2626;">
                    <div class="small text-muted">
                        <i class="fa-solid fa-circle-info text-danger me-1"></i>
                        Editing: <strong class="text-primary">{{ $currentPage['label'] }}</strong> — changes apply immediately on the live website.
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ url($currentPage['preview_url']) }}" target="_blank" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-eye me-1"></i>Preview Live
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Save {{ $currentPage['label'] }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = Array.from(document.querySelectorAll('#sectionSelectorNav [data-section-target]'));
    const sectionCards = Array.from(document.querySelectorAll('.section-editor-card'));
    const showAllBtn = document.getElementById('showAllSectionsBtn');

    navLinks.forEach((link) => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = link.dataset.sectionTarget;
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');

            // Focus the selected section card cleanly and offer "Show All"
            sectionCards.forEach((card) => {
                card.classList.toggle('d-none', card.id !== targetId);
            });
            showAllBtn?.classList.remove('d-none');
            document.getElementById(targetId)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    showAllBtn?.addEventListener('click', function () {
        sectionCards.forEach(card => card.classList.remove('d-none'));
        showAllBtn.classList.add('d-none');
    });
});
</script>
@endpush
