<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('banner_name')
                    ->required(),
                FileUpload::make('banner_image')
                    ->label('Banner Image')
                    ->required()
                    ->image()
                    ->directory('banners')
                    ->disk('public')
                    ->imageEditor()
                    ->imagePreviewHeight('200')
                    ->maxSize(2048)
                    ->helperText('Upload a banner image. Maximum size: 2MB.'),
                Toggle::make('is_active'),
                Toggle::make('is_slide'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
