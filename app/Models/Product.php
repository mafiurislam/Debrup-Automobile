<?php

namespace App\Models;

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
        'details',
        'price',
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
            return asset('storage/' . ltrim($this->featured_image, '/'));
        }

        $firstImage = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        if ($firstImage) {
            return $firstImage->image_url;
        }

        return asset('storage/seed/part-engine-1.jpg');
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
