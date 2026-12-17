@extends('layouts.frontend')

@section('title', 'Gallery — ' . ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION'))

@section('content')
    <x-inner-banner
        :title="$siteSettings['gallery_banner_title'] ?? 'Automobile & Parts Photo Gallery'"
        :subtitle="$siteSettings['gallery_banner_subtitle'] ?? 'Click any photograph to open the full-screen high-resolution lightbox viewer.'"
        :badge="$siteSettings['gallery_banner_badge'] ?? 'Workshop & Spare Parts Showcase'"
        :bgImage="$siteSettings['gallery_banner_image'] ?? 'seed/part-workshop-1.jpg'">
        <x-slot:breadcrumb>
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Gallery</li>
        </x-slot:breadcrumb>
    </x-inner-banner>

    <section class="section-pad">
        <div class="container">
            @if($labels->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
                    <a href="{{ route('gallery') }}" class="btn rounded-pill px-4 {{ !$selectedCategory ? 'btn-da-royal' : 'btn-outline-primary' }}">
                        All Photos
                    </a>
                    @foreach($labels as $label)
                        <a href="{{ route('gallery', ['filter' => $label]) }}" class="btn rounded-pill px-4 {{ $selectedCategory === $label ? 'btn-da-accent' : 'btn-outline-primary' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @forelse($galleries as $item)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="gallery-tile"
                             style="height: 250px;"
                             data-lightbox-group="full-gallery"
                             data-lightbox-src="{{ $item->image_url }}"
                             data-lightbox-caption="{{ $item->title }}{{ $item->caption ? ' — ' . $item->caption : '' }}">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                            <div class="gallery-zoom-icon">
                                <i class="fa-solid fa-expand"></i>
                            </div>
                            <div class="gallery-tile-overlay">
                                @if($item->category_label)
                                    <span class="badge bg-warning text-dark align-self-start mb-1">{{ $item->category_label }}</span>
                                @endif
                                <div class="fw-bold small">{{ $item->title }}</div>
                                @if($item->caption)
                                    <div class="text-white-50" style="font-size:0.75rem;">{{ Str::limit($item->caption, 60) }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info rounded-4 text-center py-5">
                            No gallery images uploaded yet.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $galleries->links() }}
            </div>
        </div>
    </section>
@endsection
