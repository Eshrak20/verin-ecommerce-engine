<?php

namespace App\Filament\Resources\FlashSales\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class FlashSaleDetailsForm
{
    public static function schema(): array
    {
        return [
            TextInput::make('name')
                ->label('Flash Sale Name')
                ->required()
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Description')
                ->columnSpanFull(),

            DateTimePicker::make('starts_at')
                ->label('Starts At')
                ->default(now())
                ->native(false)
                ->seconds(false)
                ->displayFormat('d M, Y h:i A')
                ->required()
                ->suffixAction(
                    Action::make('today')
                        ->label('Today')
                        ->icon('heroicon-o-calendar-days')
                        ->tooltip('Set to today')
                        ->action(fn($set) => $set('starts_at', now()))
                ),

            DateTimePicker::make('ends_at')
                ->label('Ends At')
                ->native(false)
                ->seconds(false)
                ->displayFormat('d M, Y h:i A')
                ->required()
                ->after('starts_at')
                ->suffixAction(
                    Action::make('today')
                        ->label('Today')
                        ->icon('heroicon-o-calendar-days')
                        ->tooltip('Set to today')
                        ->action(fn($set) => $set('ends_at', now()))
                ),

            Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ];
    }
}
