<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Bookings\Schemas\BookingForm;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('Simpan pesanan');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();
        $items = $record->items()->orderBy('starts_at')->orderBy('id')->get();
        $firstItem = $items->first();

        if ($record->starts_at && $record->ends_at) {
            $data['schedule_date'] = $record->starts_at->format('Y-m-d');
            $data['start_time'] = $record->starts_at->format('H:i');
            $data['end_time'] = $record->ends_at->format('H:i');
        } elseif ($firstItem) {
            $data['schedule_date'] = $firstItem->starts_at->format('Y-m-d');
            $data['start_time'] = $firstItem->starts_at->format('H:i');
            $data['end_time'] = $firstItem->ends_at->format('H:i');
        }

        $data['court_ids'] = $items
            ->pluck('court_id')
            ->map(static fn ($id): string => (string) $id)
            ->values()
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [
            ...$data,
            ...BookingForm::prepareBookingData($data),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data['booking']);
        $record->items()->delete();
        $record->items()->createMany($data['items']);

        return $record;
    }
}
