@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('page_subtitle', 'Update category details and cover image')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Category Name *</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Font Awesome Icon Class</label>
                        <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Replace Cover Image</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    <div class="col-12">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded-3 border" style="height:120px;object-fit:cover;">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="catEditActive" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="catEditActive">Active (Visible on Storefront)</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Update Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
