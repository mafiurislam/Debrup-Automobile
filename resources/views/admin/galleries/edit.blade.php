@extends('layouts.admin')

@section('title', 'Edit Gallery Photo')
@section('page_title', 'Edit Gallery Photo')
@section('page_subtitle', 'Update gallery item details or replace image')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Photo Title *</label>
                        <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Category Tag</label>
                        <input type="text" name="category_label" value="{{ old('category_label', $gallery->category_label) }}" class="form-control">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Replace Photo</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $gallery->sort_order) }}" min="0" class="form-control">
                    </div>
                    <div class="col-12">
                        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="rounded-3 border" style="max-height:160px;object-fit:cover;">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Caption</label>
                        <textarea name="caption" rows="3" class="form-control">{{ old('caption', $gallery->caption) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="galEditActive" {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="galEditActive">Active</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Update Gallery Item</button>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
