<?php

namespace App\Filament\Pages;

use App\Models\Court;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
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
        $courts = Court::query()->where('is_active', true)->orderBy('name')->get();

        $startsAt = $this->resolveHour(config('app.operational.starts_at'), 8);
        $endsAt = $this->resolveHour(config('app.operational.ends_at'), 22);

        $columnCount = max($courts->count(), 1);
        $gridMinWidth = max(640, 72 + ($columnCount * 142));
        $gridWidth = $columnCount > 4
            ? 'calc('.($columnCount * 25).'% - '.(($columnCount - 4) * 18).'px)'
            : null;

        return [
            'courts' => $courts,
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
            'orderCount' => 0,
            'unpaidCount' => 0,
            'scheduleUrl' => static::getUrl(),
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
