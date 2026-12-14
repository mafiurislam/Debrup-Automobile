@props(['product'])

<div class="product-card">
    <div class="product-card-media">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="product-badge-top-left">
            @if($product->is_featured)
                <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm">
                    <i class="fa-solid fa-star me-1"></i>Featured
                </span>
            @endif
            @if($product->is_popular)
                <span class="badge bg-danger rounded-pill shadow-sm">
                    <i class="fa-solid fa-fire me-1"></i>Popular
                </span>
            @endif
        </div>
        <span class="product-photo-count">
            <i class="fa-regular fa-images me-1"></i>{{ max(1, $product->images->count()) }} Photos
        </span>
    </div>

    <div class="product-card-body">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="product-cat-label">{{ $product->category?->name ?? 'Automobile Parts' }}</span>
            @if($product->sku)
                <span class="badge bg-light text-secondary border" style="font-size:0.7rem;">{{ $product->sku }}</span>
            @endif
        </div>

        <h3 class="product-card-title">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <p class="product-card-desc">{{ $product->short_description }}</p>

        <div class="product-card-footer">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="small text-muted" style="font-size:0.72rem;">{{ __('Price / Amount') }}</div>
                    <div class="product-price-tag">{{ $product->formatted_price }}</div>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">
                    <i class="fa-solid fa-circle-check me-1"></i>{{ __('In Stock') }}
                </span>
            </div>
            <div class="d-grid gap-2 d-sm-flex">
                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold flex-fill">
                    <i class="fa-solid fa-eye me-1"></i>{{ __('View Details') }}
                </a>
                <a href="{{ route('booking.create', ['product' => $product->slug]) }}" class="btn btn-da-accent btn-sm flex-fill">
                    <i class="fa-solid fa-calendar-check me-1"></i>{{ __('Book Now') }}
                </a>
            </div>
        </div>
    </div>
</div>
