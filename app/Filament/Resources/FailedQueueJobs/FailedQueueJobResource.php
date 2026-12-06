<?php

namespace App\Filament\Resources\FailedQueueJobs;

use App\Filament\Resources\FailedQueueJobs\Pages\ListFailedQueueJobs;
use App\Filament\Resources\FailedQueueJobs\Tables\FailedQueueJobsTable;
use App\Models\FailedQueueJob;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FailedQueueJobResource extends Resource
{
    protected static ?string $model = FailedQueueJob::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|\UnitEnum|null $navigationGroup = 'System Settings';

    protected static ?int $navigationSort = 41;

    protected static ?string $navigationLabel = 'Failed Queue Jobs';

    protected static ?string $modelLabel = 'Failed Queue Job';

    protected static ?string $pluralModelLabel = 'Failed Queue Jobs';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return FailedQueueJobsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return ['index' => ListFailedQueueJobs::route('/')];
    }
}
