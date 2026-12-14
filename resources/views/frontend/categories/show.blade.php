@extends('layouts.frontend')

@section('title', $category->name . ' — ' . ($siteSettings['site_short_name'] ?? 'DEBRUP AUTOMOBILE'))

@section('content')
    <section class="inner-page-banner">
        <div class="container position-relative" style="z-index:2;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}" class="text-warning text-decoration-none">Categories</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>
            <h1 class="display-6 fw-extrabold mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="mb-0 text-white-50" style="max-width:720px;">{{ $category->description }}</p>
            @endif
        </div>
    </section>

    <section class="section-pad section-light-band">
        <div class="container">
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">All Categories</a>
                @foreach($allCategories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}" class="btn btn-sm rounded-pill px-3 {{ $cat->id === $category->id ? 'btn-da-royal' : 'btn-outline-primary' }}">
                        {{ $cat->name }} ({{ $cat->active_products_count }})
                    </a>
                @endforeach
            </div>

            <div class="bg-white rounded-4 border shadow-sm p-3 mb-4">
                <form action="{{ route('categories.show', $category->slug) }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search within {{ $category->name }}...">
                    </div>
                    <div class="col-md-4">
                        <select name="sort" class="form-select">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-da-accent w-100">Filter</button>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 border p-5 text-center">
                            <p class="text-muted mb-3">No active products found in this category yet.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-da-royal">Explore All Products</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="mt-5 d-flex justify-content-center">{{ $products->links() }}</div>
            @endif
        </div>
    </section>
@endsection
