<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('createBooking')
                ->label('Buat Pesanan')
                ->url(BookingResource::getUrl('create')),
        ];
    }
}
