@extends('layouts.frontend')

@section('title', 'About Us — ' . ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION'))

@section('content')
    <x-inner-banner
        :title="$siteSettings['about_banner_title'] ?? ('About ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))"
        :subtitle="$siteSettings['about_banner_subtitle'] ?? ($siteSettings['site_tagline'] ?? 'Your Complete Auto Care & Parts Destination.')"
        :badge="$siteSettings['about_banner_badge'] ?? 'Car, Bus & Truck Spare Parts'"
        :bgImage="$siteSettings['about_banner_image'] ?? 'seed/debrup-brand-banner.jpg'">
        <x-slot:breadcrumb>
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">About Us</li>
        </x-slot:breadcrumb>
    </x-inner-banner>

    <section class="section-pad">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <img src="{{ \App\Support\MediaStorage::url($siteSettings['about_image'] ?? null, 'seed/debrup-brand-banner.jpg') }}"
                         alt="DEBRUP AUTOMOBILE SOLUTION"
                         class="img-fluid rounded-4 shadow-lg border border-3 border-white w-100">
                </div>
                <div class="col-lg-6">
                    <span class="section-kicker"><i class="fa-solid fa-building"></i> Who We Are</span>
                    <h2 class="section-title">{{ $siteSettings['about_title'] ?? 'Welcome to DEBRUP AUTOMOBILE SOLUTION' }}</h2>
                    <div class="section-accent-bar mb-3"></div>
                    <p class="fw-semibold text-primary mb-3">{{ $siteSettings['about_subtitle'] ?? '' }}</p>
                    <div class="text-muted lh-lg mb-4">
                        {!! nl2br(e($siteSettings['about_content'] ?? '')) !!}
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-da-royal">
                            <i class="fa-solid fa-boxes-stacked me-2"></i>Explore {{ $totalProducts }} Active Products
                        </a>
                        <a href="{{ route('booking.create') }}" class="btn btn-da-accent">
                            <i class="fa-solid fa-calendar-check me-2"></i>Book a Part / Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker"><i class="fa-solid fa-gears"></i> {{ $siteSettings['about_expertise_kicker'] ?? 'Core Expertise' }}</span>
                <h2 class="section-title">{{ $siteSettings['about_expertise_title'] ?? 'All Models. All Parts. All Repairs.' }}</h2>
                <div class="section-accent-bar mx-auto"></div>
            </div>

            <div class="row g-4">
                @php
                    $expertise = [
                        ['icon' => 'fa-solid fa-gears', 'title' => 'Engine Repair & Overhaul', 'desc' => 'Complete Volvo & multi-brand diesel/petrol engine rebuilds, water pumps, timing kits, and genuine internal spares.'],
                        ['icon' => 'fa-solid fa-car-battery', 'title' => 'Electrical Diagnostics', 'desc' => 'Computerized fault scanning, alternators, starter assemblies, sensors, and wiring harnesses.'],
                        ['icon' => 'fa-solid fa-snowflake', 'title' => 'AC Service & Repair', 'desc' => 'Heavy-duty bus & car AC compressors, condensers, gas recharge, and cabin thermal care.'],
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Brake & Suspension', 'desc' => 'Ventilated disc rotors, ceramic pads, air brake valves, shock absorbers, and air suspension bellows.'],
                        ['icon' => 'fa-solid fa-spray-can-sparkles', 'title' => 'Bodywork & Painting', 'desc' => 'Exterior body panels, headlamps, mirrors, precision denting, and factory-finish painting.'],
                        ['icon' => 'fa-solid fa-truck-fast', 'title' => 'Fleet Maintenance (Contract)', 'desc' => 'Dedicated AMC fleet contracts for Volvo coaches, logistics trucks, and corporate vehicles in Kolkata.'],
                    ];
                @endphp
                @foreach($expertise as $exp)
                    <div class="col-lg-4 col-md-6">
                        <div class="why-card">
                            <div class="why-icon-circle" style="background: linear-gradient(135deg, var(--da-navy), var(--da-royal));">
                                <i class="{{ $exp['icon'] }}"></i>
                            </div>
                            <h3 class="h5 fw-bold text-primary mb-2">{{ $exp['title'] }}</h3>
                            <p class="small text-muted mb-0 lh-lg">{{ $exp['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
