<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\Schedule;
use App\Models\Booking;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;

class TodayBookingsWidget extends Widget
{
    protected string $view = 'filament.widgets.today-bookings';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -5;

    protected static ?bool $isLazyLoaded = false;

    public function markAsPaid(int $bookingId): void
    {
        $booking = Booking::query()
            ->whereKey($bookingId)
            ->where('status', '!=', 'cancelled')
            ->first();

        if (! $booking instanceof Booking || $booking->payment_status === 'paid') {
            return;
        }

        $booking->update([
            'payment_status' => 'paid',
            'status' => $booking->status === 'pending' ? 'completed' : $booking->status,
        ]);

        $this->dispatch('booking-updated');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $todayStart = Carbon::today();
        $todayEnd = $todayStart->copy()->addDay();

        $bookings = Booking::query()
            ->with('items')
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '>=', $todayStart)
            ->where('starts_at', '<', $todayEnd)
            ->orderBy('starts_at')
            ->orderBy('id')
            ->get()
            ->map(static function (Booking $booking): array {
                $items = $booking->items->sortBy([
                    ['starts_at', 'asc'],
                    ['id', 'asc'],
                ]);
                $firstItem = $items->first();

                $startsAt = $booking->starts_at ?? $firstItem?->starts_at;
                $endsAt = $booking->ends_at ?? $firstItem?->ends_at;

                return [
                    'id' => $booking->getKey(),
                    'time' => $startsAt && $endsAt
                        ? $startsAt->format('H.i').'–'.$endsAt->format('H.i')
                        : '-',
                    'courts' => $items->pluck('court_name')->unique()->sort()->implode(', ') ?: '-',
                    'customer_name' => $booking->customer_name,
                    'customer_contact' => $booking->customer_contact,
                    'total' => 'Rp'.number_format($booking->total_amount, 0, ',', '.'),
                    'is_paid' => $booking->payment_status === 'paid',
                ];
            })
            ->all();

        return [
            'bookings' => $bookings,
            'scheduleUrl' => Schedule::getUrl(),
        ];
    }
}
