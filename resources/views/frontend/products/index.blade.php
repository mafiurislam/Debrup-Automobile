@extends('layouts.frontend')

@section('title', 'All Automobile Products — ' . ($siteSettings['site_name'] ?? 'DEBRUP AUTOMOBILE SOLUTION'))

@section('content')
    <section class="inner-page-banner">
        <div class="container position-relative" style="z-index:2;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">Products</li>
                </ol>
            </nav>
            <h1 class="display-6 fw-extrabold mb-2">
                {{ $activeCategory ? $activeCategory->name : 'All Automobile Spare Parts & Products' }}
            </h1>
            <p class="mb-0 text-white-50">Browse genuine Volvo & multi-brand automobile spare parts dynamically loaded from our inventory.</p>
        </div>
    </section>

    <section class="section-pad section-light-band">
        <div class="container">
            <!-- Search, Category Filter & Sort Toolbar -->
            <div class="bg-white rounded-4 shadow-sm border p-3 p-md-4 mb-4">
                <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-primary mb-1">{{ __('Search by Part / OEM') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search spare parts, SKU, maker...">
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold text-primary mb-1">{{ __('Vehicle Type') }}</label>
                        <select name="vehicle_type" class="form-select">
                            <option value="">{{ __('All') }} (Car/Bus/Truck)</option>
                            <option value="car" {{ request('vehicle_type') === 'car' ? 'selected' : '' }}>{{ __('Car Spare Parts') }}</option>
                            <option value="bus" {{ request('vehicle_type') === 'bus' ? 'selected' : '' }}>{{ __('Bus & Coach Spare Parts') }}</option>
                            <option value="truck" {{ request('vehicle_type') === 'truck' ? 'selected' : '' }}>{{ __('Truck & Heavy Commercial') }}</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-primary mb-1">Filter by Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->active_products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold text-primary mb-1">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest Arrivals</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-da-royal flex-fill py-2">
                            <i class="fa-solid fa-filter me-1"></i>Apply
                        </button>
                        @if(request()->hasAny(['search', 'category', 'sort', 'vehicle_type', 'maker']))
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary py-2" title="Reset Filters">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="small text-muted fw-semibold">
                    Showing <strong class="text-primary">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> of <strong class="text-primary">{{ $products->total() }}</strong> active products
                </div>
                <a href="{{ route('booking.create') }}" class="btn btn-da-accent btn-sm">
                    <i class="fa-solid fa-calendar-check me-1"></i>Custom Part Enquiry
                </a>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 border text-center p-5 shadow-sm">
                            <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>
                            <h3 class="h5 fw-bold text-primary">No Matching Products Found</h3>
                            <p class="text-muted small mb-4">Try adjusting your search keywords or category filter, or contact us directly for special order parts.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-da-royal">View All Products</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
