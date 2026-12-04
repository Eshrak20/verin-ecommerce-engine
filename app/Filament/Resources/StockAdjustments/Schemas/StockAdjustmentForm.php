<?php

namespace App\Filament\Resources\StockAdjustments\Schemas;

use App\Enums\StockAdjustmentReason;
use App\Models\StockEntry;
use App\Services\StockAdjustmentReferenceGenerator;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class StockAdjustmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Stock Adjustment')
                    ->description(
                        'Record a physical stock difference for one or more variants from a posted stock entry.'
                    )
                    ->schema([
                        Select::make('stock_entry_id')
                            ->label('Stock Entry')
                            ->options(
                                StockEntry::query()
                                    ->where('status', 'posted')
                                    ->orderByDesc('id')
                                    ->pluck('reference_no', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                /*
                                 * Clear existing adjustment items when
                                 * the stock entry changes.
                                 *
                                 * This prevents variants belonging to
                                 * the previous stock entry from remaining
                                 * selected.
                                 */
                                $set('items', []);
                            })
                            ->helperText(
                                'Only variants from this posted stock entry can be adjusted.'
                            ),

                        TextInput::make('reference_no')
                            ->label('Adjustment Reference No.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g. ADJ-26-000001')
                            ->suffixAction(
                                Action::make('generateReference')
                                    ->icon('heroicon-o-plus-circle')
                                    ->tooltip('Generate reference number')
                                    ->action(function (
                                        Set $set,
                                        StockAdjustmentReferenceGenerator $generator
                                    ) {
                                        $set(
                                            'reference_no',
                                            $generator->reference()
                                        );
                                    })
                            ),

                        Select::make('reason')
                            ->label('Adjustment Reason')
                            ->options(
                                collect(StockAdjustmentReason::cases())
                                    ->mapWithKeys(
                                        fn(
                                            StockAdjustmentReason $reason
                                        ) => [
                                            $reason->value => $reason->label(),
                                        ]
                                    )
                            )
                            ->searchable()
                            ->required(),

                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(5)
                            ->columnSpanFull()
                            ->placeholder(
                                'Add any additional notes...'
                            ),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Adjustment Items')
                    ->description(
                        'Compare system stock with the physically counted quantity.'
                    )
                    ->schema([
                        Repeater::make('items')
                            ->relationship()

                            ->mutateRelationshipDataBeforeCreateUsing(
                                function (array $data): array {
                                    $data['difference'] =
                                        (float) ($data['actual_quantity'] ?? 0)
                                        - (float) ($data['system_quantity'] ?? 0);

                                    return $data;
                                }
                            )

                            ->mutateRelationshipDataBeforeSaveUsing(
                                function (array $data): array {
                                    $data['difference'] =
                                        (float) ($data['actual_quantity'] ?? 0)
                                        - (float) ($data['system_quantity'] ?? 0);

                                    return $data;
                                }
                            )

                            ->schema(
                                StockAdjustmentItemForm::schema()
                            )

                            ->columns(3)
                            ->minItems(1)
                            ->required()
                            ->addActionLabel('Add Variant')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}