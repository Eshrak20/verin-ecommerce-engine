<?php

namespace App\Filament\Resources\QueueJobs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QueueJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('available_at')
            ->columns([
                TextColumn::make('job_name')
                    ->label('Job')
                    ->badge()
                    ->searchable(query: fn ($query, string $search) => $query->where('payload', 'like', "%{$search}%")),
                TextColumn::make('queue')->badge()->sortable(),
                TextColumn::make('attempts')->sortable(),
                TextColumn::make('available_at')->label('Available')->dateTime('d M Y H:i:s')->sortable(),
                TextColumn::make('reserved_at')->label('Reserved')->dateTime('d M Y H:i:s')->placeholder('Waiting'),
                TextColumn::make('created_at')->label('Created')->dateTime('d M Y H:i:s')->sortable(),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
