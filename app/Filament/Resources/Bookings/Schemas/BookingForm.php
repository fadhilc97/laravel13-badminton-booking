<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Court;
use App\Models\Price;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Section::make('Data pemesan')
                                    ->schema([
                                        Grid::make([
                                            'default' => 1,
                                            'sm' => 2,
                                        ])
                                            ->schema([
                                                TextInput::make('customer_name')
                                                    ->label('Nama pemesan')
                                                    ->required()
                                                    ->maxLength(255),
                                                TextInput::make('customer_contact')
                                                    ->label('No. WhatsApp / telepon')
                                                    ->tel()
                                                    ->required()
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                Section::make('Data jadwal')
                                    ->description('Berlaku untuk semua lapangan yang dipilih')
                                    ->schema([
                                        Grid::make([
                                            'default' => 1,
                                            'sm' => 3,
                                        ])
                                            ->schema([
                                                DatePicker::make('schedule_date')
                                                    ->label('Tanggal main')
                                                    ->required()
                                                    ->default(static fn (): string => now()->toDateString())
                                                    ->live()
                                                    ->afterStateUpdated(static function (Get $get, Set $set, ?Booking $record): void {
                                                        self::removeUnavailableCourts($get, $set, $record);
                                                    }),
                                                TextInput::make('start_time')
                                                    ->label('Jam mulai')
                                                    ->placeholder('Misal, 18:00')
                                                    ->mask('99:99')
                                                    ->inputMode('numeric')
                                                    ->autocomplete(false)
                                                    ->maxLength(5)
                                                    ->regex('/^([01]\d|2[0-3]):00$/')
                                                    ->validationMessages([
                                                        'regex' => 'Format jam harus HH:00 (24 jam), misal 18:00.',
                                                    ])
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(static function (Get $get, Set $set, ?Booking $record, mixed $state): void {
                                                        $defaultEndTime = self::defaultEndTime($state);

                                                        if ($defaultEndTime) {
                                                            $set('end_time', $defaultEndTime);
                                                        }

                                                        self::removeUnavailableCourts($get, $set, $record);
                                                    })
                                                    ->rules([
                                                        static fn (Get $get): Closure => static function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                                            if (blank($value) || blank($get('schedule_date'))) {
                                                                return;
                                                            }

                                                            $startsAt = self::dateTimeFrom($get('schedule_date'), $value);

                                                            if ($startsAt && $startsAt->lessThan(now())) {
                                                                $fail('Jam mulai tidak boleh sebelum waktu sekarang.');
                                                            }
                                                        },
                                                    ]),
                                                TextInput::make('end_time')
                                                    ->label('Jam selesai')
                                                    ->placeholder('Misal, 18:00')
                                                    ->mask('99:99')
                                                    ->inputMode('numeric')
                                                    ->autocomplete(false)
                                                    ->maxLength(5)
                                                    ->regex('/^([01]\d|2[0-3]):00$/')
                                                    ->validationMessages([
                                                        'regex' => 'Format jam harus HH:00 (24 jam), misal 18:00.',
                                                    ])
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(static function (Get $get, Set $set, ?Booking $record): void {
                                                        self::removeUnavailableCourts($get, $set, $record);
                                                    })
                                                    ->rules([
                                                        static fn (Get $get): Closure => static function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                                            if (blank($value) || blank($get('schedule_date')) || blank($get('start_time'))) {
                                                                return;
                                                            }

                                                            if (! self::resolveSchedule($get)) {
                                                                $fail('Jam selesai harus setelah jam mulai.');
                                                            }
                                                        },
                                                    ]),
                                            ]),
                                    ]),
                                Section::make('Pilih lapangan')
                                    ->description('Status mengikuti jadwal di atas')
                                    ->schema([
                                        CheckboxList::make('court_ids')
                                            ->label('Lapangan')
                                            ->hiddenLabel()
                                            ->view('filament.resources.bookings.components.court-checkbox-list')
                                            ->options(static fn (Get $get, ?Booking $record): array => self::courtOptions($get, $record))
                                            ->disableOptionWhen(static fn (string $value, Get $get, ?Booking $record): bool => in_array((int) $value, self::unavailableCourtIds($get, $record), true))
                                            ->in(static fn (): array => Court::query()
                                                ->where('is_active', true)
                                                ->pluck('id')
                                                ->map(static fn ($id): string => (string) $id)
                                                ->all())
                                            ->required()
                                            ->minItems(1)
                                            ->live()
                                            ->rules([
                                                static function (Get $get, ?Booking $record): Closure {
                                                    return static function (string $attribute, mixed $value, Closure $fail) use ($get, $record): void {
                                                        if (blank($value)) {
                                                            return;
                                                        }

                                                        if (! self::currentPrice()) {
                                                            $fail('Tarif per jam belum diatur.');

                                                            return;
                                                        }

                                                        $selected = array_values(array_map('intval', (array) $value));

                                                        if (array_intersect($selected, self::unavailableCourtIds($get, $record)) !== []) {
                                                            $fail('Lapangan yang dipilih sudah terisi pada jadwal tersebut.');
                                                        }
                                                    };
                                                },
                                            ]),
                                    ]),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 2,
                            ]),
                        Section::make('Ringkasan pesanan')
                            ->schema([
                                RepeatableEntry::make('summary_items')
                                    ->hiddenLabel()
                                    ->state(static fn (Get $get): array => self::summaryItems($get))
                                    ->schema([
                                        TextEntry::make('name')
                                            ->hiddenLabel()
                                            ->weight(FontWeight::SemiBold)
                                            ->columnSpan([
                                                'default' => 1,
                                                'lg' => 2,
                                            ]),
                                        TextEntry::make('subtotal')
                                            ->hiddenLabel()
                                            ->money('IDR', locale: 'id', decimalPlaces: 0)
                                            ->weight(FontWeight::SemiBold)
                                            ->alignEnd()
                                            ->columnSpan(1),
                                        TextEntry::make('calculation')
                                            ->hiddenLabel()
                                            ->color('gray')
                                            ->columnSpan([
                                                'default' => 2,
                                                'lg' => 3,
                                            ]),
                                    ])
                                    ->columns([
                                        'default' => 2,
                                        'lg' => 3,
                                    ])
                                    ->contained(false),
                                TextEntry::make('summary_empty')
                                    ->hiddenLabel()
                                    ->state('Belum ada lapangan dipilih.')
                                    ->color('gray')
                                    ->visible(static fn (Get $get): bool => self::summaryItems($get) === []),
                                TextEntry::make('summary_court_count')
                                    ->label('Jumlah lapangan')
                                    ->inlineLabel()
                                    ->state(static fn (Get $get): string => self::summaryCourtCount($get).' lapangan'),
                                TextEntry::make('summary_total_hours')
                                    ->label('Total jam main')
                                    ->inlineLabel()
                                    ->state(static fn (Get $get): string => self::formatDuration(self::summaryTotalMinutes($get))),
                                TextEntry::make('summary_total_amount')
                                    ->label('Total')
                                    ->inlineLabel()
                                    ->state(static fn (Get $get): int => self::summaryTotalAmount($get))
                                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                                    ->weight(FontWeight::Bold),
                                ToggleButtons::make('payment_status')
                                    ->label('Status pembayaran')
                                    ->options([
                                        'unpaid' => 'Belum dibayar',
                                        'paid' => 'Lunas',
                                    ])
                                    ->colors([
                                        'unpaid' => 'gray',
                                        'paid' => 'success',
                                    ])
                                    ->inline()
                                    ->required()
                                    ->default('unpaid')
                                    ->helperText('Admin bisa mengubah status ini kapan saja setelah pesanan disimpan.'),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 1,
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function prepareBookingData(array $data): array
    {
        $schedule = self::scheduleFromData($data);
        $items = self::buildBookingItems($data);
        $paymentStatus = filled($data['payment_status'] ?? null) ? (string) $data['payment_status'] : 'unpaid';

        return [
            'booking' => [
                'customer_name' => $data['customer_name'] ?? null,
                'customer_contact' => $data['customer_contact'] ?? null,
                'starts_at' => $schedule[0] ?? null,
                'ends_at' => $schedule[1] ?? null,
                'total_amount' => array_sum(array_column($items, 'subtotal')),
                'status' => $paymentStatus === 'paid' ? 'completed' : 'pending',
                'payment_status' => $paymentStatus,
            ],
            'items' => $items,
        ];
    }

    public static function buildBookingItems(array $data): array
    {
        $schedule = self::scheduleFromData($data);
        $price = self::currentPrice();

        if (! $schedule || ! $price) {
            return [];
        }

        [$startsAt, $endsAt] = $schedule;
        $durationMinutes = (int) round($startsAt->diffInMinutes($endsAt));
        $courtIds = self::parseCourtIds($data['court_ids'] ?? []);

        if ($durationMinutes <= 0 || $courtIds === []) {
            return [];
        }

        return Court::query()
            ->whereIn('id', $courtIds)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(static fn (Court $court): array => [
                'court_id' => $court->getKey(),
                'court_name' => $court->name,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'price_per_hour' => $price->amount,
                'price_id' => $price->getKey(),
                'subtotal' => self::subtotal($price->amount, $durationMinutes),
            ])
            ->all();
    }

    public static function summaryItems(Get $get): array
    {
        $schedule = self::resolveSchedule($get);
        $price = self::currentPrice();

        if (! $schedule || ! $price) {
            return [];
        }

        [$startsAt, $endsAt] = $schedule;
        $durationMinutes = (int) round($startsAt->diffInMinutes($endsAt));
        $courtIds = self::selectedCourtIds($get);

        if ($durationMinutes <= 0 || $courtIds === []) {
            return [];
        }

        $durationLabel = self::formatDuration($durationMinutes);
        $priceLabel = Number::currency($price->amount, 'IDR', 'id', 0);

        return Court::query()
            ->whereIn('id', $courtIds)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(static fn (Court $court): array => [
                'name' => $court->name,
                'calculation' => "{$durationLabel} × {$priceLabel}",
                'subtotal' => self::subtotal($price->amount, $durationMinutes),
                'duration_minutes' => $durationMinutes,
            ])
            ->all();
    }

    public static function summaryCourtCount(Get $get): int
    {
        return count(self::summaryItems($get));
    }

    public static function summaryTotalMinutes(Get $get): int
    {
        return (int) array_sum(array_column(self::summaryItems($get), 'duration_minutes'));
    }

    public static function summaryTotalAmount(Get $get): int
    {
        return (int) array_sum(array_column(self::summaryItems($get), 'subtotal'));
    }

    public static function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0 jam';
        }

        if ($minutes % 60 === 0) {
            return intdiv($minutes, 60).' jam';
        }

        return rtrim(rtrim(number_format($minutes / 60, 2, ',', '.'), '0'), ',').' jam';
    }

    public static function unavailableCourtIds(Get $get, ?Booking $record = null): array
    {
        $schedule = self::resolveSchedule($get);

        if (! $schedule) {
            return [];
        }

        [$startsAt, $endsAt] = $schedule;

        return BookingItem::query()
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->whereHas('booking', static fn (Builder $query) => $query->where('status', '!=', 'cancelled'))
            ->when($record?->exists, static fn (Builder $query) => $query->where('booking_id', '!=', $record->getKey()))
            ->pluck('court_id')
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public static function courtOptions(Get $get, ?Booking $record = null): array
    {
        $unavailable = self::unavailableCourtIds($get, $record);

        return Court::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->mapWithKeys(static function (Court $court): array {
                return [(string) $court->getKey() => $court->name];
            })
            ->all();
    }

    public static function removeUnavailableCourts(Get $get, Set $set, ?Booking $record = null): void
    {
        $selected = self::selectedCourtIds($get);
        $available = array_values(array_diff($selected, self::unavailableCourtIds($get, $record)));

        if (count($available) === count($selected)) {
            return;
        }

        $set('court_ids', array_map(static fn (int $id): string => (string) $id, $available));
    }

    public static function currentPrice(): ?Price
    {
        return Price::query()->orderBy('id')->first();
    }

    private static function resolveSchedule(Get $get): ?array
    {
        return self::scheduleFromData([
            'schedule_date' => $get('schedule_date'),
            'start_time' => $get('start_time'),
            'end_time' => $get('end_time'),
        ]);
    }

    private static function scheduleFromData(array $data): ?array
    {
        $startsAt = self::dateTimeFrom($data['schedule_date'] ?? null, $data['start_time'] ?? null);
        $endsAt = self::dateTimeFrom($data['schedule_date'] ?? null, $data['end_time'] ?? null);

        if (! $startsAt || ! $endsAt || $endsAt->lessThanOrEqualTo($startsAt)) {
            return null;
        }

        return [$startsAt, $endsAt];
    }

    private static function dateTimeFrom(mixed $dateValue, mixed $timeValue): ?Carbon
    {
        $date = $dateValue instanceof \DateTimeInterface ? $dateValue->format('Y-m-d') : (string) $dateValue;
        $time = self::normalizeTime($timeValue);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1 || ! $time) {
            return null;
        }

        try {
            $dateTime = Carbon::createFromFormat('!Y-m-d H:i', "{$date} {$time}");
        } catch (\Throwable) {
            return null;
        }

        return $dateTime ?: null;
    }

    private static function defaultEndTime(mixed $value): ?string
    {
        $startTime = self::normalizeTime($value);

        if (! $startTime) {
            return null;
        }

        try {
            return Carbon::createFromFormat('!H:i', $startTime)->addHour()->format('H:i');
        } catch (\Throwable) {
            return null;
        }
    }

    private static function normalizeTime(mixed $value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        if (! is_string($value) || preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', trim($value), $matches) !== 1) {
            return null;
        }

        return sprintf('%02d:%02d', (int) $matches[1], (int) $matches[2]);
    }

    private static function selectedCourtIds(Get $get): array
    {
        return self::parseCourtIds($get('court_ids'));
    }

    private static function parseCourtIds(mixed $value): array
    {
        return array_values(array_filter(array_map('intval', is_array($value) ? $value : [])));
    }

    private static function subtotal(int $pricePerHour, int $durationMinutes): int
    {
        return (int) round($pricePerHour * $durationMinutes / 60);
    }
}
