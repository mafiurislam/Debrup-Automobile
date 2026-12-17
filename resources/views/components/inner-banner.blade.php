@props([
    'title',
    'subtitle' => '',
    'badge' => 'Genuine Car, Bus & Truck Spare Parts',
    'bgImage' => null,
])

@php
    $fallbackBg = \App\Support\MediaStorage::url($bgImage ?: 'seed/hero-engine-studio.jpg');
@endphp

<section class="inner-page-banner" style="background-image: url('{{ $fallbackBg }}');">
    <div class="inner-banner-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center justify-content-center text-center g-3">
            <div class="col-lg-9 mx-auto">
                @if(isset($breadcrumb))
                    <nav aria-label="breadcrumb" class="mb-2 d-flex justify-content-center">
                        <ol class="breadcrumb mb-0 small justify-content-center">
                            {{ $breadcrumb }}
                        </ol>
                    </nav>
                @endif
                <div class="hero-badge mb-2">
                    <i class="fa-solid fa-gears"></i> {{ $badge }}
                </div>
                <h1 class="display-6 fw-extrabold mb-2 text-white">{{ $title }}</h1>
                @if($subtitle)
                    <p class="mb-0 text-white-50 mx-auto" style="max-width: 680px;">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
