<?php

namespace App\Filament\Resources\StockEntries\Schemas;

use App\Filament\Resources\StockEntries\Schemas\Components\StockEntryInformation;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockEntryEditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Stock Entry')
                    ->schema(
                        StockEntryInformation::schema()
                    )
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}