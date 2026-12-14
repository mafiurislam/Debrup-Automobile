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

    public static function defaults(): array
    {
        return [
            'site_name' => 'DEBRUP AUTOMOBILE SOLUTION',
            'site_short_name' => 'DEBRUP AUTOMOBILE',
            'site_tagline' => 'Your Complete Auto Care & Parts Destination.',
            'logo' => '',
            'email' => 'debrupautomobile@gmail.com',
            'phone' => '9433053668',
            'whatsapp_number' => '919433053668',
            'call_number' => '9432430360',
            'counter_number' => '9477814897',
            'address' => 'Kolkata - 700091, West Bengal, India',
            'gst_number' => '19EKVPS99451Z2',
            'working_hours' => 'Mon - Sat: 9:00 AM - 8:30 PM | Sun: 10:00 AM - 4:00 PM',
            'about_title' => 'Welcome to DEBRUP AUTOMOBILE SOLUTION',
            'about_subtitle' => 'From Volvo Commercial Fleets to Everyday Compacts: Expert Repairs & Genuine Spare Parts.',
            'about_content' => "DEBRUP AUTOMOBILE SOLUTION in Kolkata (700091) is your trusted one-stop destination for genuine automobile spare parts, Volvo heavy commercial bus & truck components, and precision multi-brand vehicle care.\n\nWe specialize in Engine Repair & Overhaul kits, Electrical Diagnostics, AC Service & Repair assemblies, Brake & Suspension systems, Bodywork & Painting spares, and Contract-Based Fleet Maintenance. Every spare part in our catalog is quality-verified for long-lasting road reliability and backed by responsive technical support.",
            'about_image' => 'seed/debrup-brand-banner.jpg',
            'about_years' => '15+',
            'about_parts_count' => '2500+',
            'about_clients_count' => '1200+',
            'footer_about' => 'One-stop shop for genuine Volvo & multi-brand automobile spare parts, mechanical & electrical diagnostics, AC repair, and contract-based fleet maintenance in Kolkata.',
            'footer_copyright' => '© ' . date('Y') . ' DEBRUP AUTOMOBILE SOLUTION. All Rights Reserved.',
            'facebook_url' => '#',
            'instagram_url' => '#',
            'youtube_url' => '#',
        ];
    }
}
