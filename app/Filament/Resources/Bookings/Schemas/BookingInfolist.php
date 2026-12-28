<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Booking;
use App\Models\BookingItem;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;

class BookingInfolist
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
                                                TextEntry::make('customer_name')
                                                    ->label('Nama pemesan'),
                                                TextEntry::make('customer_contact')
                                                    ->label('No. WhatsApp / telepon'),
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
                                                TextEntry::make('schedule_date')
                                                    ->label('Tanggal main')
                                                    ->state(static fn (Booking $record): string => self::scheduleStartsAt($record)?->format('d/m/Y') ?? '-'),
                                                TextEntry::make('start_time')
                                                    ->label('Jam mulai')
                                                    ->state(static fn (Booking $record): string => self::scheduleStartsAt($record)?->format('H:i') ?? '-'),
                                                TextEntry::make('end_time')
                                                    ->label('Jam selesai')
                                                    ->state(static fn (Booking $record): string => self::scheduleEndsAt($record)?->format('H:i') ?? '-'),
                                            ]),
                                    ]),
                                Section::make('Lapangan terpilih')
                                    ->schema([
                                        TextEntry::make('court_ids')
                                            ->label('Lapangan')
                                            ->hiddenLabel()
                                            ->state(static fn (Booking $record): array => self::courtOptions($record))
                                            ->view('filament.resources.bookings.components.court-selection-list'),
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
                                    ->state(static fn (Booking $record): array => self::summaryItems($record))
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
                                    ->visible(static fn (Booking $record): bool => self::summaryItems($record) === []),
                                TextEntry::make('summary_court_count')
                                    ->label('Jumlah lapangan')
                                    ->inlineLabel()
                                    ->state(static fn (Booking $record): string => count(self::summaryItems($record)).' lapangan'),
                                TextEntry::make('summary_total_hours')
                                    ->label('Total jam main')
                                    ->inlineLabel()
                                    ->state(static fn (Booking $record): string => BookingForm::formatDuration(self::summaryTotalMinutes($record))),
                                TextEntry::make('summary_total_amount')
                                    ->label('Total')
                                    ->inlineLabel()
                                    ->state(static fn (Booking $record): int => self::summaryTotalAmount($record))
                                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('payment_status')
                                    ->label('Status pembayaran')
                                    ->badge()
                                    ->formatStateUsing(static fn (?string $state): string => match ($state) {
                                        'unpaid' => 'Belum dibayar',
                                        'paid' => 'Lunas',
                                        'dp' => 'DP',
                                        default => (string) $state,
                                    })
                                    ->color(static fn (?string $state): string => match ($state) {
                                        'paid' => 'success',
                                        'dp' => 'warning',
                                        default => 'gray',
                                    }),
                            ])
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 1,
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function scheduleStartsAt(Booking $record): ?\DateTimeInterface
    {
        return $record->starts_at ?? self::items($record)->first()?->starts_at;
    }

    private static function scheduleEndsAt(Booking $record): ?\DateTimeInterface
    {
        return $record->ends_at ?? self::items($record)->first()?->ends_at;
    }

    private static function items(Booking $record): Collection
    {
        return $record->items
            ->sortBy([
                ['starts_at', 'asc'],
                ['id', 'asc'],
            ])
            ->values();
    }

    private static function courtOptions(Booking $record): array
    {
        return self::items($record)
            ->map(static fn (BookingItem $item): array => [
                'name' => $item->court_name,
                'selected' => true,
            ])
            ->unique('name')
            ->sortBy('name')
            ->values()
            ->all();
    }

    private static function summaryItems(Booking $record): array
    {
        return self::items($record)
            ->map(static function (BookingItem $item): array {
                $durationMinutes = (int) round($item->starts_at->diffInMinutes($item->ends_at));
                $durationLabel = BookingForm::formatDuration($durationMinutes);
                $priceLabel = Number::currency($item->price_per_hour, 'IDR', 'id', 0);

                return [
                    'name' => $item->court_name,
                    'calculation' => "{$durationLabel} × {$priceLabel}",
                    'subtotal' => $item->subtotal,
                    'duration_minutes' => $durationMinutes,
                ];
            })
            ->all();
    }

    private static function summaryTotalMinutes(Booking $record): int
    {
        return (int) array_sum(array_column(self::summaryItems($record), 'duration_minutes'));
    }

    private static function summaryTotalAmount(Booking $record): int
    {
        return (int) array_sum(array_column(self::summaryItems($record), 'subtotal'));
    }
}
