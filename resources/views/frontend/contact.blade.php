@extends('layouts.frontend')

@section('title', 'Contact Us — ' . ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION'))

@section('content')
    @php
        $whatsappClean = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? '919433053668');
        if (strlen($whatsappClean) === 10) {
            $whatsappClean = '91' . $whatsappClean;
        }
    @endphp

    <x-inner-banner
        :title="$siteSettings['contact_banner_title'] ?? 'Contact DEBRUP AUTOMOBILE SOLUTION'"
        :subtitle="$siteSettings['contact_banner_subtitle'] ?? (($siteSettings['domain'] ?? 'debrupautomobile.com') . ' • ' . __('Retail + Wholesale') . ' • ' . __('Car, Bus & Truck Spare Parts') . ' — Kolkata, West Bengal')"
        :badge="$siteSettings['contact_banner_badge'] ?? 'Phone & WhatsApp Parts Desk'"
        :bgImage="$siteSettings['contact_banner_image'] ?? 'seed/hero-bus-highway.jpg'">
        <x-slot:breadcrumb>
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Contact Us</li>
        </x-slot:breadcrumb>
    </x-inner-banner>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6">
                    <div class="why-card text-center">
                        <div class="why-icon-circle mx-auto" style="background: linear-gradient(135deg, #16A34A, #25D366);">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <h3 class="h6 fw-bold text-uppercase text-muted">WhatsApp Desk</h3>
                        <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener" class="fs-5 fw-extrabold text-success text-decoration-none">
                            {{ $siteSettings['phone'] ?? '9433053668' }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card text-center">
                        <div class="why-icon-circle mx-auto" style="background: linear-gradient(135deg, #DC2626, #F97316);">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <h3 class="h6 fw-bold text-uppercase text-muted">Direct Call Line</h3>
                        <a href="tel:{{ $siteSettings['call_number'] ?? '9432430360' }}" class="fs-5 fw-extrabold text-primary text-decoration-none">
                            {{ $siteSettings['call_number'] ?? '9432430360' }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card text-center">
                        <div class="why-icon-circle mx-auto" style="background: linear-gradient(135deg, #091B3A, #15459B);">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3 class="h6 fw-bold text-uppercase text-muted">Parts Counter</h3>
                        <a href="tel:{{ $siteSettings['counter_number'] ?? '9477814897' }}" class="fs-5 fw-extrabold text-primary text-decoration-none">
                            {{ $siteSettings['counter_number'] ?? '9477814897' }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="why-card text-center">
                        <div class="why-icon-circle mx-auto" style="background: linear-gradient(135deg, #0284C7, #0EA5E9);">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <h3 class="h6 fw-bold text-uppercase text-muted">Email Support</h3>
                        <a href="mailto:{{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}" class="small fw-bold text-primary text-decoration-none text-break">
                            {{ $siteSettings['email'] ?? 'debrupautomobile@gmail.com' }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="bg-white rounded-4 border shadow-sm p-4 p-lg-5">
                        <h2 class="h4 fw-bold text-primary mb-2">{{ $siteSettings['contact_form_title'] ?? 'Send Your Enquiry' }}</h2>
                        <p class="text-muted small mb-4">{{ $siteSettings['contact_form_subtitle'] ?? 'Fill out the form and our automobile parts specialist will respond quickly.' }}</p>

                        @if(session('contact_success'))
                            <div class="alert alert-success border-0 rounded-3 shadow-sm">
                                <i class="fa-solid fa-circle-check me-2"></i>{{ session('contact_success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Phone / WhatsApp *</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded-3 @error('phone') is-invalid @enderror" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control rounded-3" placeholder="Part enquiry, fleet AMC, etc.">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message *</label>
                                <textarea name="message" rows="5" class="form-control rounded-3 @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-3">
                                <button type="submit" class="btn btn-da-accent px-5">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Send Message
                                </button>
                                <a href="{{ route('booking.create') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                                    <i class="fa-solid fa-calendar-check me-1"></i>Go to Part Booking Form
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white rounded-4 border shadow-sm p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="h5 fw-bold text-primary mb-3"><i class="fa-solid fa-store text-warning me-2"></i>{{ $siteSettings['contact_counter_title'] ?? 'Visit Our Counter' }}</h3>
                            <p class="small text-muted mb-3">
                                <strong>Address:</strong> {{ $siteSettings['address'] ?? 'Kolkata - 700091, West Bengal, India' }}<br>
                                <strong>GSTIN:</strong> {{ $siteSettings['gst_number'] ?? '19EKVPS99451Z2' }}<br>
                                <strong>Hours:</strong> {{ $siteSettings['working_hours'] ?? 'Mon - Sat: 9:00 AM - 8:30 PM' }}
                            </p>
                            <img src="{{ \App\Support\MediaStorage::url('seed/debrup-brand-banner.jpg') }}" alt="DEBRUP AUTOMOBILE SOLUTION Card" class="img-fluid rounded-3 shadow-sm border mb-3">
                        </div>
                        <a href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode('Hello DEBRUP AUTOMOBILE SOLUTION, I have an enquiry from your website.') }}" target="_blank" rel="noopener" class="btn btn-da-whatsapp w-100 py-2">
                            <i class="fa-brands fa-whatsapp me-2"></i>Chat Live on WhatsApp
                        </a>

                        @php
                            $contactSocials = array_filter([
                                ['url' => \App\Models\Setting::normalizeUrl($siteSettings['facebook_url'] ?? ''), 'icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook', 'btn' => 'btn-outline-primary'],
                                ['url' => \App\Models\Setting::normalizeUrl($siteSettings['instagram_url'] ?? ''), 'icon' => 'fa-brands fa-instagram', 'label' => 'Instagram', 'btn' => 'btn-outline-danger'],
                                ['url' => \App\Models\Setting::normalizeUrl($siteSettings['youtube_url'] ?? ''), 'icon' => 'fa-brands fa-youtube', 'label' => 'YouTube', 'btn' => 'btn-outline-danger'],
                                ['url' => \App\Models\Setting::normalizeUrl($siteSettings['twitter_url'] ?? ''), 'icon' => 'fa-brands fa-x-twitter', 'label' => 'X (Twitter)', 'btn' => 'btn-outline-dark'],
                                ['url' => \App\Models\Setting::normalizeUrl($siteSettings['linkedin_url'] ?? ''), 'icon' => 'fa-brands fa-linkedin-in', 'label' => 'LinkedIn', 'btn' => 'btn-outline-primary'],
                            ], fn ($s) => $s['url'] !== '');
                        @endphp
                        @if(!empty($contactSocials))
                            <div class="d-flex flex-wrap gap-2 justify-content-center mt-3 pt-3 border-top">
                                @foreach($contactSocials as $soc)
                                    <a href="{{ $soc['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm {{ $soc['btn'] }} rounded-pill px-3" aria-label="{{ $soc['label'] }}">
                                        <i class="{{ $soc['icon'] }} me-1"></i>{{ $soc['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
