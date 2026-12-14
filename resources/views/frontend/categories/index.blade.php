@extends('layouts.frontend')

@section('title', 'Product Categories — ' . ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION'))

@section('content')
    <section class="inner-page-banner">
        <div class="container position-relative" style="z-index:2;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">Categories</li>
                </ol>
            </nav>
            <h1 class="display-6 fw-extrabold mb-2">Automobile Product Categories</h1>
            <p class="mb-0 text-white-50">Explore our specialized spare parts categories for Volvo fleets and all vehicle makes.</p>
        </div>
    </section>

    <section class="section-pad section-sky-band">
        <div class="container">
            <div class="row g-4">
                @forelse($categories as $category)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ route('categories.show', $category->slug) }}" class="category-portal-card" style="min-height: 295px;">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                            <div class="category-portal-overlay"></div>
                            <span class="category-count-pill">
                                <i class="fa-solid fa-box-open text-primary me-1"></i>{{ $category->active_products_count }} {{ Str::plural('Product', $category->active_products_count) }}
                            </span>
                            <div class="category-portal-body">
                                <div class="category-icon-chip">
                                    <i class="{{ $category->icon ?: 'fa-solid fa-gears' }}"></i>
                                </div>
                                <h2 class="h4 fw-bold text-white mb-2">{{ $category->name }}</h2>
                                @if($category->description)
                                    <p class="small text-white-50 mb-3">{{ $category->description }}</p>
                                @endif
                                <span class="btn btn-da-accent btn-sm px-3">
                                    View Products <i class="fa-solid fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info rounded-4 text-center py-5">No active categories available yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
