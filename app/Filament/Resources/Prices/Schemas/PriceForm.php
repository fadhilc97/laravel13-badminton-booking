<?php

namespace App\Filament\Resources\Prices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PriceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('amount')
                            ->label('Tarif per Jam')
                            ->required()
                            ->integer()
                            ->minValue(0)
                            ->prefix('Rp'),
                    ]),
            ]);
    }
}
