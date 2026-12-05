<?php

namespace App\Filament\Resources\StockAdjustments\Schemas;

use App\Models\StockAdjustment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockAdjustmentViewSchema
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Adjustment Overview')
                    ->description('Review the adjustment details and posting status.')
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reference_no')
                            ->label('Reference No.')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('stockEntry.reference_no')
                            ->label('Stock Entry')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => $state === 'approved' ? 'Posted' : ucfirst($state))
                            ->color(fn (string $state): string => $state === 'approved' ? 'success' : 'warning'),
                        TextEntry::make('reason')
                            ->label('Adjustment Reason')
                            ->badge(),
                        TextEntry::make('creator.name')
                            ->label('Created By')
                            ->placeholder('Unknown user'),
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('d M Y, h:i A'),
                        TextEntry::make('updater.name')
                            ->label('Updated By')
                            ->placeholder('Unknown user'),
                        TextEntry::make('approver.name')
                            ->label('Posted By')
                            ->placeholder('Not posted'),
                        TextEntry::make('approved_at')
                            ->label('Posted At')
                            ->dateTime('d M Y, h:i A')
                            ->placeholder('Not posted'),
                    ])
                    ->columnSpanFull(),

                Section::make('Notes')
                    ->icon('heroicon-o-document-text')
                    ->visible(fn (StockAdjustment $record): bool => filled($record->notes))
                    ->schema([
                        TextEntry::make('notes')->hiddenLabel(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
