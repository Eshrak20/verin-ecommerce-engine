<?php

namespace App\Filament\Resources\FlashSales\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FlashSaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                self::detailsSection(),
            ]);
    }

    protected static function detailsSection(): Section
    {
        return Section::make('⚡ Flash Sale Details')
            ->schema(
                FlashSaleDetailsForm::schema()
            )
            ->columns(2)
            ->columnSpanFull();
    }
}