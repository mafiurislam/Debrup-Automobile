<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = [
        'Pending',
        'Confirmed',
        'Contacted',
        'Completed',
        'Cancelled',
    ];

    protected $fillable = [
        'booking_code',
        'product_id',
        'product_name',
        'product_price',
        'customer_name',
        'phone',
        'email',
        'booking_date',
        'quantity',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'quantity' => 'integer',
            'product_price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function generateBookingCode(): string
    {
        do {
            $code = 'DA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Pending' => 'bg-warning text-dark',
            'Confirmed' => 'bg-primary',
            'Contacted' => 'bg-info text-dark',
            'Completed' => 'bg-success',
            'Cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
