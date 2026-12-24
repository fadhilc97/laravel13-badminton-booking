<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Bookings\Schemas\BookingForm;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    protected static bool $canCreateAnother = false;

    protected static ?string $title = 'Pesanan Baru';

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Simpan pesanan');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [
            ...$data,
            ...BookingForm::prepareBookingData($data),
        ];
    }

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::query()->create($data['booking']);
        $record->items()->createMany($data['items']);

        return $record;
    }
}
