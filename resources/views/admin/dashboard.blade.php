@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Dashboard Overview')
@section('page_subtitle', 'Manage website pages section-by-section, spare parts catalog, banners, and bookings')

@section('content')
    @php
        $studioPages = \App\Http\Controllers\Admin\PageEditorController::pagesMeta();
    @endphp

    <!-- COLORFUL KPI CARDS -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-royal">
                <div class="small text-white-50 fw-semibold text-uppercase">Total Products</div>
                <div class="display-6 fw-extrabold my-1">{{ $stats['total_products'] }}</div>
                <div class="small text-warning fw-semibold">{{ $stats['active_products'] }} Active on Storefront</div>
                <i class="fa-solid fa-boxes-stacked kpi-icon"></i>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-crimson">
                <div class="small text-white-50 fw-semibold text-uppercase">Categories &amp; Banners</div>
                <div class="display-6 fw-extrabold my-1">{{ $stats['total_categories'] }}</div>
                <div class="small text-white-50">{{ $stats['total_banners'] }} Hero Banner Slides</div>
                <i class="fa-solid fa-layer-group kpi-icon"></i>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-orange">
                <div class="small text-white-50 fw-semibold text-uppercase">Total Bookings</div>
                <div class="display-6 fw-extrabold my-1">{{ $stats['total_bookings'] }}</div>
                <div class="small fw-bold">{{ $stats['pending_bookings'] }} Pending Review</div>
                <i class="fa-solid fa-calendar-check kpi-icon"></i>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-emerald">
                <div class="small text-white-50 fw-semibold text-uppercase">Customer Enquiries</div>
                <div class="display-6 fw-extrabold my-1">{{ $stats['total_customers'] }}</div>
                <div class="small text-white-50">{{ $stats['unread_messages'] }} Unread Messages</div>
                <i class="fa-solid fa-users kpi-icon"></i>
            </div>
        </div>
    </div>

    <!-- PAGE-BY-PAGE WEBSITE BUILDER SHORTCUTS -->
    <div class="admin-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
            <div>
                <h2 class="h6 text-primary mb-0">
                    <i class="fa-solid fa-pen-ruler text-danger me-2"></i>All Website Pages — Section-by-Section Editor
                </h2>
                <div class="small text-muted">Select any page below to edit its banners, headings, images, logo, WhatsApp numbers, or social media links section by section.</div>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                <i class="fa-solid fa-globe me-1"></i>View Live Website
            </a>
        </div>

        <div class="row g-3">
            @foreach($studioPages as $slug => $meta)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <a href="{{ route('admin.pages.edit', $slug) }}" class="quick-page-tile">
                        <div class="quick-page-icon">
                            <i class="{{ $meta['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold small text-truncate">{{ $meta['label'] }}</div>
                            <div class="text-muted" style="font-size: 0.74rem;">{{ count($meta['sections']) }} Editable Sections</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- QUICK ACTION SHORTCUTS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">
                <i class="fa-solid fa-plus-circle me-2"></i>Add Spare Part (5+ Photos &amp; Video)
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-dark w-100 py-3 rounded-4 fw-bold shadow-sm">
                <i class="fa-solid fa-folder-plus me-2"></i>Add Category
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('admin.banners.index') }}" class="btn btn-warning text-dark w-100 py-3 rounded-4 fw-bold shadow-sm">
                <i class="fa-solid fa-panorama me-2"></i>Manage Hero Banners
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('admin.pages.edit', 'header-footer') }}#sec-social-links" class="btn btn-success w-100 py-3 rounded-4 fw-bold shadow-sm">
                <i class="fa-solid fa-share-nodes me-2"></i>Logo &amp; Social Links
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- RECENT BOOKINGS TABLE -->
        <div class="col-lg-7">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-calendar-check text-danger me-2"></i>Recent Bookings</h2>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $booking)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $booking->booking_code }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $booking->customer_name }}</div>
                                        <div class="text-muted">{{ $booking->phone }}</div>
                                    </td>
                                    <td>{{ Str::limit($booking->product_name, 30) }}</td>
                                    <td>
                                        <span class="badge {{ $booking->status_badge_class }} rounded-pill">{{ $booking->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-light border rounded-pill">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No bookings submitted yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- LATEST PRODUCTS LIST -->
        <div class="col-lg-5">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-boxes-stacked text-danger me-2"></i>Latest Products</h2>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Manage All</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($latestProducts as $prod)
                        <div class="list-group-item d-flex align-items-center gap-3 py-3">
                            <img src="{{ $prod->main_image_url }}" alt="{{ $prod->name }}" class="rounded-3 border" style="width:54px;height:54px;object-fit:cover;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold small text-truncate">{{ $prod->name }}</div>
                                <div class="text-muted" style="font-size:0.78rem;">
                                    {{ $prod->formatted_price }} • Qty: {{ $prod->stock_quantity ?? 0 }} •
                                    <span class="{{ $prod->status === 'active' ? 'text-success' : 'text-secondary' }} fw-semibold">{{ ucfirst($prod->status) }}</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.products.edit', $prod) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">No products added yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
