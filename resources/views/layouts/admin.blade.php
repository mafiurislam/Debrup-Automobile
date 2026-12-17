<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — DEBRUP AUTOMOBILE SOLUTION</title>
    <link rel="icon" href="{{ \App\Support\MediaStorage::url($siteSettings['logo'] ?? null, 'seed/debrup-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php
        $sidebarPages = \App\Http\Controllers\Admin\PageEditorController::pagesMeta();
        $isPageEditorActive = request()->routeIs('admin.pages.*') || request()->routeIs('admin.settings.*');
        $activePageSlug = request()->route('page') ?? ($isPageEditorActive ? 'header-footer' : '');
    @endphp

    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <div id="adminWrapper" class="admin-wrapper">
        <!-- LEFT SIDEBAR SLIDE MENU -->
        <aside id="adminSidebar" class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
                @if(!empty($siteSettings['logo']))
                    <img src="{{ \App\Support\MediaStorage::url($siteSettings['logo']) }}" alt="Logo" style="height:46px;width:auto;max-width:220px;object-fit:contain;border-radius:10px;background:#fff;padding:4px 8px;">
                @else
                    <div class="admin-brand-icon">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <div>
                        <div class="fw-extrabold lh-1" style="font-size:1.05rem;">DEBRUP AUTO</div>
                        <div class="small text-warning" style="font-size:0.72rem;">Admin Control Panel</div>
                    </div>
                @endif
            </a>

            <div class="flex-grow-1 pb-4">
                <div class="sidebar-section-label">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-gauge-high"></i>Dashboard</span>
                </a>

                <div class="sidebar-section-label">Website Page Builder</div>
                <button type="button"
                        class="admin-nav-link {{ $isPageEditorActive ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        data-bs-target="#allPagesSubmenu"
                        aria-expanded="true">
                    <span><i class="fa-solid fa-layer-group"></i>All Website Pages</span>
                    <i class="fa-solid fa-chevron-down small m-0" style="width:auto;"></i>
                </button>
                <div class="collapse show" id="allPagesSubmenu">
                    <div class="sidebar-submenu">
                        @foreach($sidebarPages as $slug => $meta)
                            <a href="{{ route('admin.pages.edit', $slug) }}"
                               class="sidebar-sub-link {{ (request()->routeIs('admin.pages.*') && $activePageSlug === $slug) ? 'active' : '' }}">
                                <i class="{{ $meta['icon'] }}"></i>
                                <span>{{ $meta['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="sidebar-section-label">Catalog &amp; Bookings</div>
                <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-boxes-stacked"></i>Products</span>
                </a>
                <a href="{{ route('admin.products.create') }}" class="admin-nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-circle-plus"></i>Add New Product</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-tags"></i>Categories</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-calendar-check"></i>Bookings</span>
                    @if(($pendingBookingsCount ?? 0) > 0)
                        <span class="badge bg-danger rounded-pill">{{ $pendingBookingsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.messages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-envelope-open-text"></i>Enquiries</span>
                    @if(($unreadMessagesCount ?? 0) > 0)
                        <span class="badge bg-info text-dark rounded-pill">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>

                <div class="sidebar-section-label">Media &amp; Settings</div>
                <a href="{{ route('admin.banners.index') }}" class="admin-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-panorama"></i>Hero Banners</span>
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-images"></i>Photo Gallery</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span><i class="fa-solid fa-sliders"></i>All Settings &amp; Social</span>
                </a>

                <div class="sidebar-section-label">Live Website</div>
                <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                    <span><i class="fa-solid fa-arrow-up-right-from-square"></i>View Live Website</span>
                </a>
            </div>

            <div class="p-3 border-top border-white border-opacity-10">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold text-white border-danger">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN WORKSPACE -->
        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button id="sidebarToggleBtn" type="button" class="btn btn-outline-dark btn-sm rounded-3 px-2 py-1" title="Toggle Slide Menu">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-extrabold text-primary">@yield('page_title', 'Dashboard')</h1>
                        <div class="small text-muted d-none d-sm-block">@yield('page_subtitle', 'DEBRUP AUTOMOBILE SOLUTION Management Portal')</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <a href="{{ route('admin.pages.edit', 'home') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-none d-xl-inline-flex align-items-center gap-1 fw-semibold">
                        <i class="fa-solid fa-pen-ruler"></i> Page Editor
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary fw-bold rounded-pill px-3 d-none d-md-inline-flex align-items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Add Product
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="fa-solid fa-globe"></i> Visit Site
                    </a>
                    <div class="d-flex align-items-center gap-2 ps-2 border-start">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="d-none d-md-block lh-sm">
                            <div class="small fw-bold">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-muted" style="font-size:0.72rem;">{{ auth()->user()->username ?? 'admin12345' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('adminWrapper');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');

            function closeMobileSidebar() {
                sidebar?.classList.remove('open');
                backdrop?.classList.remove('open');
            }

            toggleBtn?.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    sidebar?.classList.toggle('open');
                    backdrop?.classList.toggle('open');
                } else {
                    wrapper?.classList.toggle('sidebar-collapsed');
                }
            });

            backdrop?.addEventListener('click', closeMobileSidebar);

            // Live image preview for any file input with data-preview-target
            document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
                input.addEventListener('change', function () {
                    const target = document.getElementById(input.dataset.previewTarget);
                    const file = input.files?.[0];
                    if (target && file) {
                        target.src = URL.createObjectURL(file);
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
