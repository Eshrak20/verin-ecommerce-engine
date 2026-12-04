<?php

namespace App\Filament\Resources\StockEntries\Schemas\Components;

use App\Models\Supplier;
use App\Services\StockEntryReferenceGenerator;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class StockEntryInformation
{
    public static function schema(): array
    {
        return [
            Select::make('supplier_id')
                ->label('Supplier')
                ->options(
                    Supplier::query()
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->pluck('name', 'id')
                )
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('reference_no')
                ->label('Reference No.')
                ->required()
                ->unique(ignoreRecord: true)
                ->suffixAction(
                    Action::make('generateReference')
                        ->label('Generate')
                        ->icon('heroicon-o-sparkles')
                        ->tooltip('Generate Reference No.')
                        ->action(
                            fn ($set) => $set(
                                'reference_no',
                                app(
                                    StockEntryReferenceGenerator::class
                                )->reference()
                            )
                        )
                ),

            TextInput::make('challan_no')
                ->label('Challan No.')
                ->suffixAction(
                    Action::make('generateChallan')
                        ->label('Generate')
                        ->icon('heroicon-o-sparkles')
                        ->tooltip('Generate Challan No.')
                        ->action(
                            fn ($set) => $set(
                                'challan_no',
                                app(
                                    StockEntryReferenceGenerator::class
                                )->challan()
                            )
                        )
                ),

            DateTimePicker::make('entry_date')
                ->label('Entry Date & Time')
                ->native(false)
                ->seconds(false)
                ->displayFormat('d M, Y h:i A')
                ->required()
                ->suffixAction(
                    Action::make('today')
                        ->label('Today')
                        ->icon('heroicon-o-calendar-days')
                        ->tooltip('Set to today')
                        ->action(
                            fn ($set) => $set(
                                'entry_date',
                                now()
                            )
                        )
                ),

            Textarea::make('notes')
                ->label('Notes')
                ->rows(5)
                ->columnSpanFull(),
        ];
    }
}