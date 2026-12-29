<?php

namespace App\Listeners;

use App\Events\BookingPaid;

class RecordBookingPayment
{
    public function handle(BookingPaid $event): void
    {
        $event->booking->payments()->create([
            'paid_date' => now()->toDateString(),
            'amount' => $event->booking->total_amount,
            'status' => 'done',
        ]);
    }
}
