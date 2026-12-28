<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Court;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<int, Court> $courts
 */
class Schedule extends Page
{
    protected static ?string $slug = 'schedule';

    protected static ?string $navigationLabel = 'Jadwal';

    protected static ?string $title = 'Jadwal Pesanan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = -1;

    protected string $view = 'filament.pages.schedule';

    public string $selectedDate = '';

    public function mount(): void
    {
        $this->selectedDate = $this->resolveDate(request()->query('date'))->toDateString();
    }

    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $date = Carbon::createFromFormat('!Y-m-d', $this->selectedDate) ?: Carbon::today();
        $dayStart = $date->copy()->startOfDay();
        $dayEnd = $date->copy()->addDay()->startOfDay();
        $courts = Court::query()->where('is_active', true)->orderBy('name')->get();
        $courtColumns = $courts->values()->mapWithKeys(
            static fn (Court $court, int $index): array => [$court->getKey() => $index + 2],
        );

        $items = BookingItem::query()
            ->with('booking')
            ->where('starts_at', '<', $dayEnd)
            ->where('ends_at', '>', $dayStart)
            ->whereIn('court_id', $courts->pluck('id'))
            ->whereHas('booking', static fn (Builder $query) => $query->where('status', '!=', 'cancelled'))
            ->orderBy('starts_at')
            ->orderBy('id')
            ->get();

        $booked = [];
        $taken = [];
        $bookings = collect();

        foreach ($items as $item) {
            $booking = $item->booking;
            $column = $courtColumns->get($item->court_id);

            if (! $booking instanceof Booking || ! is_int($column)) {
                continue;
            }

            $itemStart = $item->starts_at->lessThan($dayStart) ? $dayStart->copy() : $item->starts_at->copy();
            $itemEnd = $item->ends_at->greaterThan($dayEnd) ? $dayEnd->copy() : $item->ends_at->copy();
            $startMinutes = (int) $dayStart->diffInMinutes($itemStart);
            $durationMinutes = (int) $itemStart->diffInMinutes($itemEnd);
            $startHour = intdiv($startMinutes, 60);
            $span = max(1, (int) ceil((($startMinutes % 60) + $durationMinutes) / 60));

            if ($startHour > 23 || $durationMinutes <= 0) {
                continue;
            }

            $span = min($span, 24 - $startHour);
            $isPaid = $booking->payment_status === 'paid';

            for ($hour = $startHour; $hour < $startHour + $span; $hour++) {
                $taken[$item->court_id][$hour] = true;
            }

            $booked[] = [
                'col' => $column,
                'row' => ($startHour + 2).($span > 1 ? ' / span '.$span : ''),
                'name' => $booking->customer_name,
                'time' => $item->starts_at->format('H.i').'-'.$item->ends_at->format('H.i'),
                'status' => $isPaid ? 'Sudah Bayar' : 'Belum Bayar',
                'phone' => $booking->customer_contact,
                'long' => $durationMinutes > 60,
                'url' => BookingResource::getUrl($booking->status === 'pending' ? 'edit' : 'view', ['record' => $booking]),
                'bg' => $isPaid ? '#1d4ed8' : '#fed7aa',
                'fg' => $isPaid ? '#ffffff' : '#7c2d12',
                'edge' => $isPaid ? '#1d4ed8' : '#c2410c',
            ];

            $bookings->put($booking->getKey(), $booking);
        }

        $startsAt = $this->resolveHour(config('app.operational.starts_at'), 8);
        $endsAt = $this->resolveHour(config('app.operational.ends_at'), 22);

        $columnCount = max($courts->count(), 1);
        $gridMinWidth = max(640, 72 + ($columnCount * 142));
        $gridWidth = $columnCount > 4
            ? 'calc('.($columnCount * 25).'% - '.(($columnCount - 4) * 18).'px)'
            : null;

        return [
            'courts' => $courts,
            'booked' => $booked,
            'taken' => $taken,
            'isoDate' => $date->toDateString(),
            'dayName' => $date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
            'prevDate' => $date->copy()->subDay()->toDateString(),
            'nextDate' => $date->copy()->addDay()->toDateString(),
            'today' => Carbon::today()->toDateString(),
            'hours' => range(0, 23),
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
            'columnCount' => $columnCount,
            'gridMinWidth' => $gridMinWidth,
            'gridWidth' => $gridWidth,
            'orderCount' => $bookings->count(),
            'unpaidCount' => $bookings->where('payment_status', '!=', 'paid')->count(),
            'scheduleUrl' => static::getUrl(),
            'createBookingUrl' => BookingResource::getUrl('create'),
        ];
    }

    private function resolveDate(mixed $value): Carbon
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
            try {
                $date = Carbon::createFromFormat('!Y-m-d', $value);
            } catch (\Throwable) {
                $date = null;
            }

            if ($date instanceof Carbon && $date->toDateString() === $value) {
                return $date;
            }
        }

        return Carbon::today();
    }

    private function resolveHour(mixed $value, int $default): int
    {
        if (is_string($value) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value, $matches) === 1) {
            return (int) $matches[1];
        }

        return $default;
    }
}
