<?php

namespace App\Filament\Resources\Courts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CourtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([TextInput::make('name')
                        ->label('Nama')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),

                    ]),
            ]);
    }
}
