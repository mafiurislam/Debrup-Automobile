@extends('layouts.admin')

@section('title', 'Manage Products')
@section('page_title', 'Product Management')
@section('page_subtitle', 'Add unlimited automobile products, manage 5+ images, featured status, and visibility')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width:220px;" placeholder="Search name or SKU...">
                <select name="category_id" class="form-select form-select-sm" style="width:180px;">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="width:130px;">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.products.create') }}" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i>Add New Product
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width:76px;">Photo</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Amount & Qty</th>
                        <th>Media</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="rounded-3 border" style="width:62px;height:52px;object-fit:cover;">
                            </td>
                            <td>
                                <div class="fw-bold text-primary">{{ $product->name }}</div>
                                <div class="text-muted" style="font-size:0.78rem;">
                                    Slug: <code>/products/{{ $product->slug }}</code>
                                    @if($product->sku) • SKU: {{ $product->sku }} @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $product->category?->name ?? 'N/A' }}</span>
                            </td>
                            <td class="fw-bold text-dark">
                                {{ $product->formatted_price }}
                                <div class="small fw-semibold {{ ($product->stock_quantity ?? 0) > 0 ? 'text-success' : 'text-danger' }}">
                                    Qty: {{ $product->stock_quantity ?? 0 }}
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $product->images_count >= 5 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill">
                                    <i class="fa-regular fa-images me-1"></i>{{ $product->images_count }} Photos
                                </span>
                                @if(($product->videos_count ?? 0) > 0)
                                    <span class="badge bg-danger-subtle text-danger rounded-pill mt-1">
                                        <i class="fa-solid fa-video me-1"></i>{{ $product->videos_count }} Video{{ $product->videos_count > 1 ? 's' : '' }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $product->is_featured ? 'btn-warning text-dark' : 'btn-outline-secondary' }} rounded-pill py-0 px-2" title="Toggle Featured">
                                        <i class="fa-solid fa-star"></i> {{ $product->is_featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $product->status === 'active' ? 'btn-success' : 'btn-secondary' }} rounded-pill py-0 px-2">
                                        {{ ucfirst($product->status) }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill" title="View Live Page">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill" title="Edit Product">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product and its uploaded images permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Delete Product">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                No products found. Click <strong>Add New Product</strong> to upload your first automobile product with 5+ photos!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
