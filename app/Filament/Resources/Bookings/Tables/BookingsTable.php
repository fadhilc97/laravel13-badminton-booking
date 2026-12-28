<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal Pembuatan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_contact')
                    ->label('Kontak Pelanggan')
                    ->searchable(),
                TextColumn::make('starts_at')
                    ->label('Jadwal')
                    ->formatStateUsing(static function (Booking $record): string {
                        if (! $record->starts_at || ! $record->ends_at) {
                            return '-';
                        }

                        return $record->starts_at->format('d/m/Y H:i').' - '.$record->ends_at->format('H:i');
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(static fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make()
                    ->visible(static fn (Booking $record): bool => $record->status === 'completed')
                    ->url(static fn (Booking $record): string => BookingResource::getUrl('view', ['record' => $record])),
                EditAction::make()
                    ->visible(static fn (Booking $record): bool => $record->status === 'pending'),
            ])
            ->toolbarActions([])
            ->defaultSort('created_at', 'desc');
    }
}
