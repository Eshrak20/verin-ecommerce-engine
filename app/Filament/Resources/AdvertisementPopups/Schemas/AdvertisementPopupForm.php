<?php

namespace App\Filament\Resources\AdvertisementPopups\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AdvertisementPopupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image')
                    ->required()
                    ->image()
                    ->directory('advertisement-popups')
                    ->disk('public')
                    ->imageEditor()
                    ->imagePreviewHeight('200')
                    ->maxSize(2048),
                TextInput::make('url')
                    ->label('URL')
                    ->url()
                    ->required()
                    ->maxLength(255),
                TextInput::make('start_delay')
                    ->label('Start Delay')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(4294967295)
                    ->suffix('seconds')
                    ->default(0)
                    ->required(),
                TextInput::make('stay_delay')
                    ->label('Stay Delay')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(4294967295)
                    ->suffix('seconds')
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
