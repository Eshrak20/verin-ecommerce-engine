<?php

namespace App\Filament\Resources\StockEntries\Schemas;

use App\Models\StockEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockEntryViewSchema
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        self::stockEntrySection(),
                        self::purchaseSummarySection(),
                    ])
                    ->columns([
                        'default' => 1,
                        'lg' => 2,
                    ])
                    ->columnSpanFull(),

                self::notesSection(),
            ]);
    }

    protected static function stockEntrySection(): Section
    {
        return Section::make('Stock Entry')
            ->description('Information about this stock entry.')
            ->icon('heroicon-o-clipboard-document-list')
            ->columns(2)
            ->schema([
                TextEntry::make('reference_no')
                    ->label('Reference No.')
                    ->weight('bold')
                    ->copyable(),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'posted' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),

                TextEntry::make('supplier.name')
                    ->label('Supplier')
                    ->icon('heroicon-o-building-storefront'),

                TextEntry::make('challan_no')
                    ->label('Challan No.')
                    ->placeholder('—')
                    ->copyable(),

                TextEntry::make('entry_date')
                    ->label('Entry Date')
                    ->dateTime('d M, Y h:i A')
                    ->icon('heroicon-o-calendar-days'),

                TextEntry::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M, Y h:i A')
                    ->icon('heroicon-o-clock'),
            ]);
    }

    protected static function purchaseSummarySection(): Section
    {
        return Section::make('Purchase Summary')
            ->description('Summary of this purchase.')
            ->icon('heroicon-o-calculator')
            ->columns(2)
            ->schema([
                TextEntry::make('items_count')
                    ->label('Total Items')
                    ->state(
                        fn (StockEntry $record): int =>
                            $record->items->count()
                    )
                    ->badge()
                    ->color('gray'),

                TextEntry::make('total_quantity')
                    ->label('Total Quantity')
                    ->state(
                        fn (StockEntry $record): float =>
                            (float) $record->items->sum('quantity')
                    )
                    ->numeric(decimalPlaces: 2),

                TextEntry::make('grand_total')
                    ->label('Grand Total')
                    ->state(
                        fn (StockEntry $record): float =>
                            (float) $record->items->sum('total_cost')
                    )
                    ->money('BDT')
                    ->weight('bold')
                    ->size('lg')
                    ->columnSpanFull(),
            ]);
    }

    protected static function notesSection(): Section
    {
        return Section::make('Notes')
            ->icon('heroicon-o-document-text')
            ->visible(
                fn (StockEntry $record): bool =>
                    filled($record->notes)
            )
            ->schema([
                TextEntry::make('notes')
                    ->hiddenLabel()
                    ->columnSpanFull(),
            ])
            ->columnSpanFull();
    }
}