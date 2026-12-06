<?php

namespace App\Filament\Resources\FailedQueueJobs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FailedQueueJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('failed_at', 'desc')
            ->columns([
                TextColumn::make('job_name')
                    ->label('Job')
                    ->badge()
                    ->searchable(query: fn ($query, string $search) => $query->where('payload', 'like', "%{$search}%")),
                TextColumn::make('queue')->badge()->sortable(),
                TextColumn::make('failed_at')->dateTime('d M Y H:i:s')->sortable(),
                TextColumn::make('exception')->label('Exception')->limit(100)->tooltip(fn (string $state): string => $state),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
