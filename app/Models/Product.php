<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'vehicle_compatibility',
        'short_description',
        'description_point_1',
        'description_point_2',
        'description_point_3',
        'details',
        'price',
        'stock_quantity',
        'featured_image',
        'status',
        'is_featured',
        'is_popular',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
            'is_popular' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(ProductVideo::class)->orderBy('sort_order')->orderBy('id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->where('is_popular', true);
    }

    public function getMainImageUrlAttribute(): string
    {
        if ($this->featured_image) {
            return MediaStorage::url($this->featured_image, 'seed/part-engine-1.jpg');
        }

        $firstImage = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        if ($firstImage) {
            return $firstImage->image_url;
        }

        return MediaStorage::url('seed/part-engine-1.jpg');
    }

    public function getCardPointsAttribute(): array
    {
        $points = array_values(array_filter([
            trim((string) $this->description_point_1),
            trim((string) $this->description_point_2),
            trim((string) $this->description_point_3),
        ], fn (string $v) => $v !== ''));

        if (count($points) > 0) {
            return array_slice($points, 0, 3);
        }

        // Graceful fallback for legacy records created before 3-point fields existed
        $raw = preg_split('/[\r\n•]+|[.;,]\s+/', trim((string) $this->short_description)) ?: [];
        $fallback = [];
        foreach ($raw as $part) {
            $clean = trim($part, " \t\n\r\0\x0B•-");
            if ($clean !== '') {
                $fallback[] = Str::limit($clean, 60);
            }
            if (count($fallback) === 3) {
                break;
            }
        }

        return $fallback;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '₹' . number_format((float) $this->price, 0);
    }

    public function syncFeaturedImage(): void
    {
        $featured = $this->images()->where('is_featured', true)->first()
            ?? $this->images()->orderBy('sort_order')->orderBy('id')->first();

        if ($featured) {
            if (! $featured->is_featured) {
                $this->images()->update(['is_featured' => false]);
                $featured->update(['is_featured' => true]);
            }
            $this->updateQuietly(['featured_image' => $featured->image_path]);
        } else {
            $this->updateQuietly(['featured_image' => null]);
        }
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
