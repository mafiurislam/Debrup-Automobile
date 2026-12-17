@extends('layouts.admin')

@section('title', 'Website Settings & Content')
@section('page_title', 'Website Content & Settings')
@section('page_subtitle', 'Customize Logo, About Us, Contact Details, WhatsApp integration, and Footer without editing code')

@section('content')
    @if($errors->any())
        <div class="alert alert-danger small rounded-4"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Branding & Logo -->
            <div class="col-lg-6">
                <div class="admin-card p-4 h-100">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom"><i class="fa-solid fa-palette text-warning me-2"></i>Branding & Website Logo</h2>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Full Business Name *</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Short Brand Name *</label>
                        <input type="text" name="site_short_name" value="{{ old('site_short_name', $settings['site_short_name'] ?? '') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tagline</label>
                        <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold small">Upload Custom Logo (PNG/WEBP/JPG)</label>
                        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="form-control">
                    </div>
                    @if(!empty($settings['logo']))
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <img src="{{ \App\Support\MediaStorage::url($settings['logo']) }}" alt="Current Logo" style="max-height:48px;" class="border rounded p-1">
                            <div class="form-check small">
                                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo">
                                <label class="form-check-label text-danger" for="removeLogo">Revert to default icon badge</label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Contact & WhatsApp -->
            <div class="col-lg-6">
                <div class="admin-card p-4 h-100">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom"><i class="fa-solid fa-phone-volume text-success me-2"></i>Contact & WhatsApp Integration</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Official Email *</label>
                            <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Primary Phone (Display) *</label>
                            <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">WhatsApp Number (with 91) *</label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Call Line Number</label>
                            <input type="text" name="call_number" value="{{ old('call_number', $settings['call_number'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Counter Number</label>
                            <input type="text" name="counter_number" value="{{ old('counter_number', $settings['counter_number'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">GST Number</label>
                            <input type="text" name="gst_number" value="{{ old('gst_number', $settings['gst_number'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Showroom / Counter Address</label>
                            <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Working Hours</label>
                            <input type="text" name="working_hours" value="{{ old('working_hours', $settings['working_hours'] ?? '') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Us Section -->
            <div class="col-12">
                <div class="admin-card p-4">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom"><i class="fa-solid fa-building text-info me-2"></i>About Us & Welcome Section</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Welcome Heading</label>
                            <input type="text" name="about_title" value="{{ old('about_title', $settings['about_title'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Welcome Subtitle</label>
                            <input type="text" name="about_subtitle" value="{{ old('about_subtitle', $settings['about_subtitle'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">About Us Content</label>
                            <textarea name="about_content" rows="5" class="form-control">{{ old('about_content', $settings['about_content'] ?? '') }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Years Experience Stat</label>
                            <input type="text" name="about_years" value="{{ old('about_years', $settings['about_years'] ?? '15+') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Genuine Parts Stat</label>
                            <input type="text" name="about_parts_count" value="{{ old('about_parts_count', $settings['about_parts_count'] ?? '2500+') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Happy Clients Stat</label>
                            <input type="text" name="about_clients_count" value="{{ old('about_clients_count', $settings['about_clients_count'] ?? '1200+') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Update About Image</label>
                            <input type="file" name="about_image" accept="image/jpeg,image/png,image/webp" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="col-12" id="social-media-links">
                <div class="admin-card p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h2 class="h6 text-primary mb-0"><i class="fa-solid fa-share-nodes text-danger me-2"></i>Social Media Links</h2>
                            <div class="small text-muted">Add your full profile/channel URLs below. These links appear on your website footer and contact page.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-facebook text-primary me-1"></i>Facebook Page URL</label>
                            <input type="text" name="facebook_url" value="{{ old('facebook_url', ($settings['facebook_url'] ?? '') === '#' ? '' : ($settings['facebook_url'] ?? '')) }}" class="form-control" placeholder="https://facebook.com/yourpage">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-instagram text-danger me-1"></i>Instagram Profile URL</label>
                            <input type="text" name="instagram_url" value="{{ old('instagram_url', ($settings['instagram_url'] ?? '') === '#' ? '' : ($settings['instagram_url'] ?? '')) }}" class="form-control" placeholder="https://instagram.com/yourprofile">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-youtube text-danger me-1"></i>YouTube Channel URL</label>
                            <input type="text" name="youtube_url" value="{{ old('youtube_url', ($settings['youtube_url'] ?? '') === '#' ? '' : ($settings['youtube_url'] ?? '')) }}" class="form-control" placeholder="https://youtube.com/@yourchannel">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-x-twitter text-dark me-1"></i>X (Twitter) URL</label>
                            <input type="text" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" class="form-control" placeholder="https://x.com/yourhandle">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-linkedin text-primary me-1"></i>LinkedIn URL</label>
                            <input type="text" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" class="form-control" placeholder="https://linkedin.com/company/yourcompany">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold"><i class="fa-brands fa-whatsapp text-success me-1"></i>WhatsApp Channel / Custom Link (Optional)</label>
                            <input type="text" name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url'] ?? '') }}" class="form-control" placeholder="Leave blank to auto-use WhatsApp number">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Settings -->
            <div class="col-12">
                <div class="admin-card p-4">
                    <h2 class="h6 text-primary mb-3 pb-2 border-bottom"><i class="fa-solid fa-shoe-prints text-warning me-2"></i>Footer Content</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Footer Short About Text</label>
                            <textarea name="footer_about" rows="3" class="form-control">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Copyright Text</label>
                            <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg fw-bold px-5 rounded-4 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save All Website Settings
                </button>
            </div>
        </div>
    </form>
@endsection
