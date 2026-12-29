<?php

namespace App\Models;

use App\Events\BookingPaid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $starts_at
 * @property Carbon|null $ends_at
 */
#[Fillable(['customer_name', 'customer_contact', 'starts_at', 'ends_at', 'total_amount', 'status', 'payment_status'])]
class Booking extends Model
{
    protected static function booted(): void
    {
        static::created(function (Booking $booking): void {
            if ($booking->payment_status === 'paid') {
                BookingPaid::dispatch($booking);
            }
        });

        static::updated(function (Booking $booking): void {
            if ($booking->wasChanged('payment_status') && $booking->payment_status === 'paid') {
                BookingPaid::dispatch($booking);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'total_amount' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
