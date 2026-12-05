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
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class StockAdjustmentForm
{
    public static function configure(Schema $schema): Schema
    {
        $isEditing = $schema->getOperation() === 'edit';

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
                            ->disabled($isEditing)
                            ->rule(Rule::exists('stock_entries', 'id')->where('status', 'posted'))
                            ->afterStateUpdated(fn (Set $set) => $set('items', []))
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
                                        fn (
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

                ...($isEditing ? [] : [self::itemsSection()]),
            ]);
    }

    private static function itemsSection(): Section
    {
        return Section::make('Adjustment Items')
            ->schema([
                Repeater::make('items')
                    ->relationship()
                    ->table([
                        Repeater\TableColumn::make('Variant')->width('28%')->markAsRequired(),
                        Repeater\TableColumn::make('System Qty'),
                        Repeater\TableColumn::make('Type')->markAsRequired(),
                        Repeater\TableColumn::make('Adjustment Qty')->markAsRequired(),
                        Repeater\TableColumn::make('New Qty'),
                        Repeater\TableColumn::make('Difference'),
                        Repeater\TableColumn::make('Reason')->width('18%'),
                    ])
                    ->compact()
                    ->reorderable(false)
                    ->schema(StockAdjustmentItemForm::schema())
                    ->mutateRelationshipDataBeforeCreateUsing(
                        fn (array $data): array => StockAdjustmentItemForm::itemData($data)
                    )
                    ->minItems(1)
                    ->required()
                    ->addActionLabel('Add Variant')
                    ->columnSpanFull(),
            ])
            ->columnSpanFull();
    }
}
