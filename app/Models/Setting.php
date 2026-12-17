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
        ];
    }
}
