@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('page_title', 'Category Management')
@section('page_subtitle', 'Create unlimited automobile product categories with cover images')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 mb-0 text-primary"><i class="fa-solid fa-layer-group text-warning me-2"></i>All Categories</h2>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i>Add Category
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width:72px;">Image</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded-3 border" style="width:58px;height:46px;object-fit:cover;">
                            </td>
                            <td>
                                <div class="fw-bold text-primary">
                                    <i class="{{ $category->icon ?: 'fa-solid fa-gears' }} text-warning me-1"></i>{{ $category->name }}
                                </div>
                                <div class="text-muted" style="font-size:0.78rem;">{{ Str::limit($category->description, 60) }}</div>
                            </td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td><span class="badge bg-primary-subtle text-primary rounded-pill">{{ $category->products_count }} Products</span></td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                    {{ $category->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
