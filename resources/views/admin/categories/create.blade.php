@extends('layouts.admin')

@section('title', 'Add Category')
@section('page_title', 'Create New Category')
@section('page_subtitle', 'Add a new automobile parts category to your website')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Category Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Clutch & Transmission Parts" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Font Awesome Icon Class</label>
                        <input type="text" name="icon" value="{{ old('icon', 'fa-solid fa-gears') }}" class="form-control" placeholder="fa-solid fa-gears">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Category Cover Image</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Brief overview of spare parts in this category...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="catActive" checked>
                            <label class="form-check-label small fw-semibold" for="catActive">Active (Visible on Storefront)</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Save Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
