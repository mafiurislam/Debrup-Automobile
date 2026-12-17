<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function allAsMap(): array
    {
        try {
            if (! Schema::hasTable('settings')) {
                return static::defaults();
            }

            return Cache::remember('site_settings_map', 300, function () {
                return array_merge(
                    static::defaults(),
                    static::query()->pluck('value', 'key')->toArray()
                );
            });
        } catch (\Throwable $e) {
            return static::defaults();
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allAsMap();

        return $map[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        Cache::forget('site_settings_map');
    }

    public static function normalizeUrl(?string $value): string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '#') {
            return '';
        }

        if (preg_match('#^https?://#i', $trimmed)) {
            return $trimmed;
        }

        return 'https://' . ltrim($trimmed, '/');
    }

    public static function defaults(): array
    {
        return [
            'site_name' => 'DEBRUP AUTOMOBILE SOLUTION',
            'site_short_name' => 'DEBRUP AUTOMOBILE',
            'site_tagline' => 'Retail & Wholesale • Car, Bus & Truck Spare Parts',
            'domain' => 'debrupautomobile.com',
            'logo' => 'seed/debrup-logo.png',
            'email' => 'debrupautomobile@gmail.com',
            'phone' => '9433053668',
            'whatsapp_number' => '919433053668',
            'call_number' => '9432430360',
            'counter_number' => '9477814897',
            'address' => 'Kolkata - 700091, West Bengal, India',
            'gst_number' => '19EKVPS99451Z2',
            'working_hours' => 'Mon - Sat: 9:00 AM - 8:30 PM | Sun: 10:00 AM - 4:00 PM',
            'about_title' => 'Welcome to DEBRUP AUTOMOBILE SOLUTION',
            'about_subtitle' => 'Retail & Wholesale Hub for Car, Bus ও Truck Spare Parts in Kolkata, West Bengal.',
            'about_content' => "DEBRUP AUTOMOBILE SOLUTION (debrupautomobile.com) in Kolkata, West Bengal (700091) is your trusted Retail & Wholesale destination for genuine Car, Bus, and Truck spare parts, Volvo heavy commercial components, and precision multi-brand auto care.\n\nWe serve individual car owners, garages, bus operators, and commercial truck fleets with both OEM and cost-effective quality aftermarket parts — supported by instant Phone (9432430360) and WhatsApp (9433053668) ordering, GST billing, and contract-based fleet maintenance.",
            'about_image' => 'seed/debrup-brand-banner.jpg',
            'about_years' => '15+',
            'about_parts_count' => '2500+',
            'about_clients_count' => '1200+',
            'footer_about' => 'One-stop shop for genuine Volvo & multi-brand automobile spare parts, mechanical & electrical diagnostics, AC repair, and contract-based fleet maintenance in Kolkata.',
            'footer_copyright' => '© ' . date('Y') . ' DEBRUP AUTOMOBILE SOLUTION. All Rights Reserved.',
            'facebook_url' => '#',
            'instagram_url' => '#',
            'youtube_url' => '#',
            'twitter_url' => '',
            'linkedin_url' => '',
            'whatsapp_url' => '',

            // Home Page Section Texts
            'home_cat_kicker' => 'Search by Category',
            'home_cat_title' => 'Browse Genuine Car, Bus & Truck Parts',
            'home_makers_kicker' => 'Car, Bus & Truck Spare Parts',
            'home_makers_title' => 'Search by Vehicle Type & Popular Makers',
            'home_makers_subtitle' => 'Select your vehicle category or maker below to explore OEM and aftermarket spare parts available for Retail & Wholesale in Kolkata, West Bengal.',
            'home_featured_kicker' => 'Top Highlights',
            'home_featured_title' => 'Featured Automobile Products',
            'home_latest_kicker' => 'Fresh Inventory',
            'home_latest_title' => 'Latest Arrivals',
            'home_why_kicker' => 'Our Promise',
            'home_why_title' => 'Why Choose DEBRUP AUTOMOBILE SOLUTION?',
            'why_1_title' => 'Car, Bus & Truck Experts',
            'why_1_desc' => 'Complete mechanical, electrical diagnostics, AC repair & genuine spare parts for Volvo buses, commercial trucks, and passenger cars.',
            'why_2_title' => 'Retail + Wholesale Pricing',
            'why_2_desc' => '100% authentic, GST-billed OEM & quality aftermarket spares available for single retail buyers and bulk wholesale orders.',
            'why_3_title' => 'Phone & WhatsApp Order',
            'why_3_desc' => 'Instant part confirmation & order booking via Phone (9432430360), WhatsApp (9433053668), or online enquiry form.',
            'why_4_title' => 'Kolkata Dispatch & Support',
            'why_4_desc' => 'Fast counter pickup in Kolkata, West Bengal and contract-based fleet maintenance across Eastern India.',
            'home_contact_badge' => 'Order via Phone & WhatsApp',
            'home_contact_title' => 'Contact & Instant Parts Enquiry',
            'home_contact_subtitle' => 'Retail & Wholesale orders for Car, Bus & Truck Spare Parts across Kolkata, West Bengal. Connect directly via Phone or WhatsApp.',
            'home_contact_form_title' => 'Send Us a Quick Message',
            'home_contact_form_subtitle' => 'Looking for Retail or Wholesale Car, Bus, or Truck spare parts? Write your part name or vehicle details below.',

            // Inner Page Banners & Headings
            'about_banner_badge' => 'Car, Bus & Truck Spare Parts',
            'about_banner_title' => 'About DEBRUP AUTOMOBILE',
            'about_banner_subtitle' => 'Retail & Wholesale • Car, Bus & Truck Spare Parts',
            'about_banner_image' => 'seed/debrup-brand-banner.jpg',
            'about_expertise_kicker' => 'Core Expertise',
            'about_expertise_title' => 'All Models. All Parts. All Repairs.',

            'products_banner_badge' => 'Retail & Wholesale Spare Parts',
            'products_banner_title' => 'All Automobile Spare Parts & Products',
            'products_banner_subtitle' => 'Browse genuine Volvo & multi-brand automobile spare parts dynamically loaded from our inventory.',
            'products_banner_image' => 'seed/hero-engine-studio.jpg',

            'categories_banner_badge' => 'Spare Parts Directory',
            'categories_banner_title' => 'Automobile Product Categories',
            'categories_banner_subtitle' => 'Explore our specialized spare parts categories for Volvo fleets and all vehicle makes.',
            'categories_banner_image' => 'seed/hero-truck-fleet.jpg',

            'gallery_banner_badge' => 'Workshop & Spare Parts Showcase',
            'gallery_banner_title' => 'Automobile & Parts Photo Gallery',
            'gallery_banner_subtitle' => 'Click any photograph to open the full-screen high-resolution lightbox viewer.',
            'gallery_banner_image' => 'seed/part-workshop-1.jpg',

            'booking_banner_badge' => 'Instant WhatsApp Booking',
            'booking_banner_title' => 'Confirm Your Part Booking',
            'booking_banner_subtitle' => 'Genuine Car, Bus & Truck Spare Parts — Instant WhatsApp Booking Confirmation',
            'booking_banner_image' => 'seed/volvo-engine-real.jpg',

            'contact_banner_badge' => 'Phone & WhatsApp Parts Desk',
            'contact_banner_title' => 'Contact DEBRUP AUTOMOBILE SOLUTION',
            'contact_banner_subtitle' => 'debrupautomobile.com • Retail + Wholesale • Car, Bus & Truck Spare Parts — Kolkata, West Bengal',
            'contact_banner_image' => 'seed/hero-bus-highway.jpg',
            'contact_form_title' => 'Send Your Enquiry',
            'contact_form_subtitle' => 'Fill out the form and our automobile parts specialist will respond quickly.',
            'contact_counter_title' => 'Visit Our Counter',
        ];
    }
}
