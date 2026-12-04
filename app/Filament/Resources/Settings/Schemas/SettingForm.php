<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Company')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Company Name')
                            ->maxLength(255)
                            ->required(),

                        RichEditor::make('copyright_text')
                            ->label('Copyright Text')
                            ->maxLength(255),

                        RichEditor::make('short_description')
                            ->label('Short Description')
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Contact')
                    ->schema([
                        Repeater::make('addresses')
                            ->label('Addresses')
                            ->schema([
                                RichEditor::make('address')
                                    ->label('Address Description')
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('map_url')
                                    ->label('Google Maps URL')
                                    ->placeholder('https://maps.google.com/...')
                                    ->url()
                                    ->maxLength(1000)
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add Address')
                            ->reorderable(true)
                            ->collapsible()
                            ->cloneable()
                            ->columnSpanFull(),

                        Repeater::make('phones')
                            ->label('Phones')
                            ->schema([
                                TextInput::make('phone')
                                    ->required()
                                    ->tel()
                                    ->maxLength(50),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add Phone'),

                        Repeater::make('emails')
                            ->label('Emails')
                            ->schema([
                                TextInput::make('email')
                                    ->required()
                                    ->email()
                                    ->maxLength(255),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add Email'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Social Links')
                    ->schema([
                        Repeater::make('social_links')
                            ->label('Social Links')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('platform')
                                            ->required()
                                            ->maxLength(100),

                                        TextInput::make('url')
                                            ->required()
                                            ->url()
                                            ->maxLength(1000),

                                        TextInput::make('icon')
                                            ->label('Icon')
                                            ->maxLength(255),
                                    ]),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add Social Link')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Download Options')
                    ->schema([
                        Repeater::make('download_options')
                            ->label('Download Options')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        self::publicImageUpload('image', 'settings/download-options')
                                            ->required(),

                                        TextInput::make('url')
                                            ->required()
                                            ->url()
                                            ->maxLength(1000),
                                    ]),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add Download Option')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Logos')
                    ->schema([
                        self::publicImageUpload('logos.light_theme', 'settings/logos')
                            ->label('Light Theme'),

                        self::publicImageUpload('logos.dark_theme', 'settings/logos')
                            ->label('Dark Theme'),

                        self::publicImageUpload('logos.favicon', 'settings/logos', 512)
                            ->label('Favicon')
                            ->imageEditor(false),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    private static function publicImageUpload(string $name, string $directory, int $maxSize = 2048): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk('public')
            ->visibility('public')
            ->directory($directory)
            ->imageEditor()
            ->maxSize($maxSize)
            ->getUploadedFileUsing(function (BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                $uploadedFile = $component->getUploadedFile($file, $storedFileNames);

                if ($uploadedFile === null) {
                    return null;
                }

                $uploadedFile['url'] = '/storage/' . ltrim($file, '/');

                return $uploadedFile;
            });
    }
}
