<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['customer_name', 'customer_contact', 'total_amount', 'status', 'payment_status'])]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }
}
