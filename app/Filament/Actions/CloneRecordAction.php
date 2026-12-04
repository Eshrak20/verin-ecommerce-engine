<?php

namespace App\Filament\Actions;

use Closure;
use Filament\Actions\ReplicateAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CloneRecordAction
{
    /**
     * @param  array<int, string>  $uniqueColumns
     */
    public static function make(array $uniqueColumns = [], ?Closure $mutateRecordDataUsing = null): ReplicateAction
    {
        return ReplicateAction::make('clone')
            ->label('Clone')
            ->modalHeading('Clone record')
            ->modalSubmitActionLabel('Clone')
            ->successNotificationTitle('Record cloned')
            ->color('gray')
            ->icon(Heroicon::Square2Stack)
            ->requiresConfirmation()
            ->mutateRecordDataUsing(function (array $data, Model $record) use ($uniqueColumns, $mutateRecordDataUsing): array {
                foreach ($uniqueColumns as $column) {
                    if (! array_key_exists($column, $data)) {
                        continue;
                    }

                    $data[$column] = self::uniqueCloneValue($record, $column, $data[$column]);
                }

                if ($mutateRecordDataUsing !== null) {
                    $data = $mutateRecordDataUsing($data, $record);
                }

                return $data;
            });
    }

    private static function uniqueCloneValue(Model $record, string $column, mixed $value): mixed
    {
        if (blank($value)) {
            return $value;
        }

        $baseValue = (string) $value;
        $usesSlugFormat = Str::contains($column, 'slug');
        $separator = $usesSlugFormat ? '-' : ' ';
        $copySuffix = $usesSlugFormat ? 'copy' : 'Copy';
        $candidate = "{$baseValue}{$separator}{$copySuffix}";
        $counter = 2;

        while ($record->newQuery()->where($column, $candidate)->exists()) {
            $candidate = "{$baseValue}{$separator}{$copySuffix}{$separator}{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
