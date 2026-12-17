@props(['product'])

@php
    $firstVideo = $product->videos->first();
    $qty = (int) ($product->stock_quantity ?? 0);
    $points = $product->card_points;
    $slides = $product->images->isNotEmpty()
        ? $product->images->map(fn ($img) => $img->image_url)->values()
        : collect([$product->main_image_url]);
    $slideCount = $slides->count();
@endphp

<div class="product-card">
    <div class="product-card-media" data-product-slider data-slide-count="{{ $slideCount }}">
        <div class="product-card-slider-viewport">
            <div class="product-card-slider-track">
                @foreach($slides as $idx => $slideUrl)
                    <a href="{{ route('products.show', $product->slug) }}" class="product-card-slide">
                        <img src="{{ $slideUrl }}" alt="{{ $product->name }} — Image {{ $idx + 1 }}" loading="lazy">
                    </a>
                @endforeach
            </div>
        </div>

        @if($slideCount > 1)
            <button type="button" class="product-slide-nav prev" data-slide-prev aria-label="Previous Image">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="product-slide-nav next" data-slide-next aria-label="Next Image">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div class="product-slide-dots" aria-hidden="true">
                @for($d = 0; $d < min($slideCount, 8); $d++)
                    <button type="button" class="product-slide-dot {{ $d === 0 ? 'active' : '' }}" data-slide-to="{{ $d }}" aria-label="Slide {{ $d + 1 }}"></button>
                @endfor
            </div>
        @endif

        @if($firstVideo)
            <video class="product-card-video d-none" controls playsinline preload="metadata" poster="{{ $product->main_image_url }}">
                <source src="{{ $firstVideo->video_url }}">
            </video>
            <button type="button"
                    class="product-video-toggle-btn"
                    title="Watch Product Video"
                    aria-label="Play Video">
                <i class="fa-solid fa-play"></i>
                <span>{{ __('Video') }}</span>
            </button>
        @endif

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

        <span class="product-photo-count" data-slide-counter>
            <i class="fa-regular fa-images me-1"></i>1/{{ $slideCount }}
            @if($product->videos->isNotEmpty())
                <span class="ms-1"><i class="fa-solid fa-video"></i> {{ $product->videos->count() }}</span>
            @endif
        </span>
    </div>

    <div class="product-card-body">
        <h3 class="product-card-title" title="{{ $product->name }}">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <ul class="product-card-points">
            @for($i = 0; $i < 3; $i++)
                @if(isset($points[$i]))
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span title="{{ $points[$i] }}">{{ $points[$i] }}</span>
                    </li>
                @endif
            @endfor
        </ul>

        <div class="product-card-footer">
            <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                <div class="product-price-tag">{{ $product->formatted_price }}</div>
                @if($qty > 0)
                    <span class="product-qty-pill in-stock">
                        <i class="fa-solid fa-cubes me-1"></i>{{ __('Qty') }}: {{ $qty }}
                    </span>
                @else
                    <span class="product-qty-pill out-stock">
                        <i class="fa-solid fa-circle-xmark me-1"></i>{{ __('Out of Stock') }}
                    </span>
                @endif
            </div>

            <div class="d-flex gap-1 gap-sm-2">
                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-xs rounded-pill fw-semibold flex-fill">
                    <i class="fa-solid fa-eye me-1"></i>{{ __('Details') }}
                </a>
                <a href="{{ route('booking.create', ['product' => $product->slug]) }}" class="btn btn-da-accent btn-xs flex-fill">
                    <i class="fa-solid fa-calendar-check me-1"></i>{{ __('Book Now') }}
                </a>
            </div>
        </div>
    </div>
</div>
