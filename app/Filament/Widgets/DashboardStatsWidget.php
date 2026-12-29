<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Livewire\Attributes\On;

class DashboardStatsWidget extends Widget
{
    protected string $view = 'filament.widgets.dashboard-stats';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -10;

    protected static ?bool $isLazyLoaded = false;

    #[On('booking-updated')]
    public function refreshStats(): void {}

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $todayStart = Carbon::today();
        $todayEnd = $todayStart->copy()->addDay();

        $todayBookings = Booking::query()
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '>=', $todayStart)
            ->where('starts_at', '<', $todayEnd);

        $orderCount = (clone $todayBookings)->count();

        $unpaidCount = (clone $todayBookings)
            ->where('payment_status', '!=', 'paid')
            ->count();

        $paidTotal = (int) Payment::query()
            ->where('status', 'done')
            ->whereDate('paid_date', $todayStart->toDateString())
            ->sum('amount');

        $courtCount = BookingItem::query()
            ->whereHas('booking', static function (Builder $query) use ($todayStart, $todayEnd): void {
                $query
                    ->where('status', '!=', 'cancelled')
                    ->where('starts_at', '>=', $todayStart)
                    ->where('starts_at', '<', $todayEnd);
            })
            ->distinct()
            ->count('court_id');

        return [
            'orderCount' => $orderCount,
            'courtCount' => $courtCount,
            'unpaidCount' => $unpaidCount,
            'paidTotal' => 'Rp'.number_format($paidTotal, 0, ',', '.'),
        ];
    }
}
