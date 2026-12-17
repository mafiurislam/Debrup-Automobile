<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Setting;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageEditorController extends Controller
{
    public static function pagesMeta(): array
    {
        return [
            'header-footer' => [
                'label' => 'Header, Logo & Footer',
                'icon' => 'fa-solid fa-window-maximize',
                'preview_url' => '/',
                'description' => 'Edit website Logo, business name, phone/WhatsApp numbers, social media links, and footer content.',
                'sections' => [
                    ['id' => 'sec-branding', 'title' => 'Header Logo & Branding', 'icon' => 'fa-solid fa-image'],
                    ['id' => 'sec-contact-info', 'title' => 'Phone, WhatsApp & Address', 'icon' => 'fa-brands fa-whatsapp'],
                    ['id' => 'sec-social-links', 'title' => 'Social Media Links', 'icon' => 'fa-solid fa-share-nodes'],
                    ['id' => 'sec-footer', 'title' => 'Footer & Copyright', 'icon' => 'fa-solid fa-shoe-prints'],
                ],
            ],
            'home' => [
                'label' => 'Home Page',
                'icon' => 'fa-solid fa-house',
                'preview_url' => '/',
                'description' => 'Customize every homepage section: Hero Banners, Categories heading, Vehicle Makers, Products headings, Why Choose Us, and Contact section.',
                'sections' => [
                    ['id' => 'sec-home-banners', 'title' => 'Hero Banner Slides', 'icon' => 'fa-solid fa-panorama'],
                    ['id' => 'sec-home-categories', 'title' => 'Categories & Makers Headings', 'icon' => 'fa-solid fa-layer-group'],
                    ['id' => 'sec-home-products', 'title' => 'Featured & Latest Products Titles', 'icon' => 'fa-solid fa-boxes-stacked'],
                    ['id' => 'sec-home-why', 'title' => 'Why Choose Us (4 Cards)', 'icon' => 'fa-solid fa-thumbs-up'],
                    ['id' => 'sec-home-contact', 'title' => 'Homepage Contact & Enquiry', 'icon' => 'fa-solid fa-envelope'],
                ],
            ],
            'about' => [
                'label' => 'About Us Page',
                'icon' => 'fa-solid fa-building',
                'preview_url' => '/about',
                'description' => 'Edit the About page banner, welcome story, brand image, business stats, and core expertise heading.',
                'sections' => [
                    ['id' => 'sec-about-banner', 'title' => 'About Page Banner', 'icon' => 'fa-solid fa-panorama'],
                    ['id' => 'sec-about-story', 'title' => 'Welcome Story, Photo & Stats', 'icon' => 'fa-solid fa-book-open'],
                    ['id' => 'sec-about-expertise', 'title' => 'Core Expertise Heading', 'icon' => 'fa-solid fa-gears'],
                ],
            ],
            'products' => [
                'label' => 'Products Page',
                'icon' => 'fa-solid fa-gears',
                'preview_url' => '/products',
                'description' => 'Customize the Products catalog banner and quickly manage parts, photos, 3 points, quantity, and videos.',
                'sections' => [
                    ['id' => 'sec-products-banner', 'title' => 'Products Page Banner', 'icon' => 'fa-solid fa-panorama'],
                    ['id' => 'sec-products-catalog', 'title' => 'Spare Parts Catalog Quick Access', 'icon' => 'fa-solid fa-boxes-stacked'],
                ],
            ],
            'categories' => [
                'label' => 'Categories Page',
                'icon' => 'fa-solid fa-tags',
                'preview_url' => '/categories',
                'description' => 'Edit the Categories page banner and manage spare-part categories.',
                'sections' => [
                    ['id' => 'sec-categories-banner', 'title' => 'Categories Page Banner', 'icon' => 'fa-solid fa-panorama'],
                    ['id' => 'sec-categories-list', 'title' => 'Active Categories Overview', 'icon' => 'fa-solid fa-layer-group'],
                ],
            ],
            'gallery' => [
                'label' => 'Gallery Page',
                'icon' => 'fa-solid fa-images',
                'preview_url' => '/gallery',
                'description' => 'Edit the Gallery page banner and manage workshop & spare parts showcase photos.',
                'sections' => [
                    ['id' => 'sec-gallery-banner', 'title' => 'Gallery Page Banner', 'icon' => 'fa-solid fa-panorama'],
                    ['id' => 'sec-gallery-items', 'title' => 'Uploaded Gallery Photos', 'icon' => 'fa-solid fa-camera-retro'],
                ],
            ],
            'booking-contact' => [
                'label' => 'Booking & Contact Pages',
                'icon' => 'fa-solid fa-calendar-check',
                'preview_url' => '/contact',
                'description' => 'Edit the Booking page banner, Contact page banner, and enquiry form headings.',
                'sections' => [
                    ['id' => 'sec-booking-banner', 'title' => 'Booking Page Banner', 'icon' => 'fa-solid fa-calendar-check'],
                    ['id' => 'sec-contact-banner', 'title' => 'Contact Page Banner', 'icon' => 'fa-solid fa-phone-volume'],
                    ['id' => 'sec-contact-headings', 'title' => 'Contact Form & Counter Headings', 'icon' => 'fa-solid fa-envelope-open-text'],
                ],
            ],
        ];
    }

    public function edit(string $page = 'home'): View
    {
        $pages = static::pagesMeta();
        if (! array_key_exists($page, $pages)) {
            $page = 'home';
        }

        $settings = Setting::allAsMap();
        $currentPage = $pages[$page];

        $banners = $page === 'home' ? Banner::orderBy('sort_order')->orderBy('id')->get() : collect();
        $categories = in_array($page, ['home', 'categories'], true)
            ? Category::withCount('products')->orderBy('sort_order')->get()
            : collect();
        $galleries = $page === 'gallery' ? Gallery::orderBy('sort_order')->orderByDesc('id')->take(12)->get() : collect();
        $productsCount = Product::count();
        $activeProductsCount = Product::active()->count();

        return view('admin.pages.edit', compact(
            'page',
            'pages',
            'currentPage',
            'settings',
            'banners',
            'categories',
            'galleries',
            'productsCount',
            'activeProductsCount'
        ));
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $pages = static::pagesMeta();
        if (! array_key_exists($page, $pages)) {
            abort(404);
        }

        $imageFields = [
            'logo' => ['dir' => 'branding', 'group' => 'general', 'max' => 3072],
            'about_image' => ['dir' => 'branding', 'group' => 'about', 'max' => 5120],
            'about_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
            'products_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
            'categories_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
            'gallery_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
            'booking_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
            'contact_banner_image' => ['dir' => 'banners', 'group' => 'pages', 'max' => 5120],
        ];

        $rules = [
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ];
        foreach ($imageFields as $field => $cfg) {
            $rules[$field] = ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:' . $cfg['max']];
        }

        $validated = $request->validate($rules);

        $socialKeys = ['facebook_url', 'instagram_url', 'youtube_url', 'twitter_url', 'linkedin_url', 'whatsapp_url'];

        foreach ($validated['settings'] ?? [] as $key => $value) {
            if (! is_string($key) || $key === '') {
                continue;
            }

            if (in_array($key, $socialKeys, true)) {
                Setting::setValue($key, Setting::normalizeUrl($value), 'social');
            } else {
                $group = str_starts_with($key, 'about_') ? 'about' : (str_starts_with($key, 'footer_') ? 'footer' : 'pages');
                Setting::setValue($key, trim((string) $value), $group);
            }
        }

        if ($request->boolean('remove_logo')) {
            MediaStorage::deleteSafe(Setting::getValue('logo'));
            Setting::setValue('logo', '', 'general');
        }

        foreach ($imageFields as $field => $cfg) {
            if ($request->hasFile($field)) {
                MediaStorage::deleteSafe(Setting::getValue($field));
                $storedPath = MediaStorage::storeImage($request->file($field), $cfg['dir']);
                Setting::setValue($field, $storedPath, $cfg['group']);
            }
        }

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', $pages[$page]['label'] . ' sections updated successfully!');
    }
}
