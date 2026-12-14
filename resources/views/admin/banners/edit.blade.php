@extends('layouts.admin')

@section('title', 'Edit Hero Banner')
@section('page_title', 'Edit Hero Banner Slide')
@section('page_subtitle', 'Update homepage banner text, links, or image')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="admin-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger small rounded-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Banner Heading *</label>
                        <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Top Badge Text</label>
                        <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Primary Button Label</label>
                        <input type="text" name="primary_button_text" value="{{ old('primary_button_text', $banner->primary_button_text) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Primary Button URL</label>
                        <input type="text" name="primary_button_url" value="{{ old('primary_button_url', $banner->primary_button_url) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Secondary Button Label</label>
                        <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text', $banner->secondary_button_text) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Secondary Button URL</label>
                        <input type="text" name="secondary_button_url" value="{{ old('secondary_button_url', $banner->secondary_button_url) }}" class="form-control">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Replace Background Image</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0" class="form-control">
                    </div>
                    <div class="col-12">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="rounded-3 border" style="max-height:150px;object-fit:cover;">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="banEditActive" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="banEditActive">Active on Homepage</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 rounded-3">Update Banner</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
