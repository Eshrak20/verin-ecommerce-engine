<?php

namespace App\Services;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttributeValueService
{

    public function create(
        Attribute $attribute,
        array $valueGroups
    ): void {
        $this->validateDuplicates($valueGroups);

        DB::transaction(function () use ($attribute, $valueGroups) {
            $values = $this->flattenGroups($valueGroups);

            $this->createValues($attribute, $values);
        });
    }

    public function sync(
        Attribute $attribute,
        array $valueGroups
    ): void {
        $this->validateDuplicates($valueGroups);

        DB::transaction(function () use ($attribute, $valueGroups) {
            $existingValues = $attribute
                ->values()
                ->get()
                ->keyBy(
                    fn(AttributeValue $value) =>
                    $this->makeKey(
                        $value->value,
                        $value->unit_id
                    )
                );

            $submittedValues = $this->flattenGroups($valueGroups)
                ->keyBy(
                    fn(array $value) =>
                    $this->makeKey(
                        $value['value'],
                        $value['unit_id']
                    )
                );

            $this->createNewValues(
                $attribute,
                $existingValues,
                $submittedValues
            );

            $this->deleteRemovedValues(
                $existingValues,
                $submittedValues
            );
        });
    }

    public function groupForForm(Attribute $attribute): array
    {
        return $attribute
            ->values()
            ->get()
            ->groupBy('unit_id')
            ->map(function (Collection $values, $unitId) {
                return [
                    'values' => $values
                        ->pluck('value')
                        ->values()
                        ->toArray(),

                    'unit_id' => $unitId !== null
                        ? (int) $unitId
                        : null,
                ];
            })
            ->values()
            ->toArray();
    }


    protected function flattenGroups(array $valueGroups): Collection
    {
        return collect($valueGroups)
            ->flatMap(function (array $group) {
                $unitId = $group['unit_id'] ?? null;

                return collect($group['values'] ?? [])
                    ->map(function ($value) use ($unitId) {
                        return [
                            'value' => trim((string) $value),

                            'unit_id' => $unitId !== null
                                ? (int) $unitId
                                : null,
                        ];
                    });
            })
            ->filter(
                fn(array $value) =>
                $value['value'] !== ''
            )
            ->values();
    }

    protected function validateDuplicates(
        array $valueGroups
    ): void {
        $seen = [];

        foreach ($valueGroups as $groupIndex => $group) {
            $unitId = $group['unit_id'] ?? null;

            foreach ($group['values'] ?? [] as $value) {
                $value = trim((string) $value);

                if ($value === '') {
                    continue;
                }

                $key = $this->makeKey($value, $unitId);

                if (isset($seen[$key])) {
                    throw ValidationException::withMessages([
                        "value_groups.{$groupIndex}.values" =>
                        "Duplicate value '{$value}' for this unit already exists in another value group.",
                    ]);
                }

                $seen[$key] = true;
            }
        }
    }

    protected function createValues(
        Attribute $attribute,
        Collection $values
    ): void {
        foreach ($values as $value) {
            $attribute->values()->create([
                'value' => $value['value'],
                'unit_id' => $value['unit_id'],
                'is_active' => true,
            ]);
        }
    }

    protected function createNewValues(
        Attribute $attribute,
        Collection $existingValues,
        Collection $submittedValues
    ): void {
        foreach ($submittedValues as $key => $value) {
            if ($existingValues->has($key)) {
                continue;
            }

            $attribute->values()->create([
                'value' => $value['value'],
                'unit_id' => $value['unit_id'],
                'is_active' => true,
            ]);
        }
    }

    protected function deleteRemovedValues(
        Collection $existingValues,
        Collection $submittedValues
    ): void {
        foreach ($existingValues as $key => $existingValue) {
            if ($submittedValues->has($key)) {
                continue;
            }

            $this->deleteValue($existingValue);
        }
    }

    protected function deleteValue(
        AttributeValue $value
    ): void {
        if ($value->variants()->exists()) {
            throw ValidationException::withMessages([
                'value_groups' =>
                "Cannot remove {$value->value} "
                    . ($value->unit?->symbol ?? '')
                    . ' because it is currently used by a product variant.',
            ]);
        }

        $value->delete();
    }

    protected function makeKey(
        string $value,
        ?int $unitId
    ): string {
        return mb_strtolower(trim($value))
            . '|'
            . ($unitId ?? 'null');
    }

    public function validateRemovals(
        Attribute $attribute,
        array $valueGroups
    ): void {
        $submittedValues = $this->flattenGroups($valueGroups)
            ->keyBy(
                fn(array $value) => $this->makeKey(
                    $value['value'],
                    $value['unit_id']
                )
            );

        $existingValues = $attribute->values()->get();

        foreach ($existingValues as $existingValue) {
            $key = $this->makeKey(
                $existingValue->value,
                $existingValue->unit_id
            );

            if ($submittedValues->has($key)) {
                continue;
            }

            if (! $existingValue->variants()->exists()) {
                continue;
            }

            throw ValidationException::withMessages([
                'value_groups' => sprintf(
                    'Cannot remove "%s" because it is currently used by a product variant. Remove or update the associated product variant first.',
                    $existingValue->value
                ),
            ]);
        }
    }
}
