<?php

namespace App\Filament\Resources\ProductReviews;

use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\Concerns\RequiresResourcePermission;
use App\Filament\Resources\ProductReviews\Pages\ManageProductReviews;
use App\Models\ProductReview;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductReviewResource extends Resource
{
    use RequiresResourcePermission;

    protected static ?string $permissionResource = 'product_reviews';

    protected static ?string $model = ProductReview::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|\UnitEnum|null $navigationGroup = 'Product Management';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canApprove(): bool
    {
        return static::canViewAny() && static::allows('approve');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user.name')->label('Customer')->placeholder('Deleted user'),
            TextEntry::make('product.name')->label('Product'),
            TextEntry::make('rating')->suffix(' / 5'),
            TextEntry::make('review')->columnSpanFull(),
            ImageEntry::make('files')->imageHeight(200)->columnSpanFull(),
            TextEntry::make('approved_at')->dateTime()->placeholder('Pending approval'),
            TextEntry::make('approver.name')->label('Approved by'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['user', 'product']))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->label('Customer')->searchable()->placeholder('Deleted user'),
                TextColumn::make('product.name')->searchable(),
                TextColumn::make('rating')->suffix(' / 5')->sortable(),
                TextColumn::make('review')->limit(60)->wrap(),
                TextColumn::make('approved_at')->label('Approved')->dateTime()->placeholder('Pending')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()
                    ->label('Archived reviews')
                    ->trueLabel('Include archived reviews')
                    ->falseLabel('Only archived reviews'),
                TernaryFilter::make('approved_at')->label('Approved')->nullable(),
            ])
            ->recordActions([
                ViewAction::make()->authorize(fn (ProductReview $record): bool => static::canView($record)),
                Action::make('approve')
                    ->authorize(fn (): bool => static::canApprove())
                    ->color('success')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->requiresConfirmation()
                    ->visible(fn (ProductReview $record): bool => $record->approved_at === null && static::canApprove())
                    ->action(function (ProductReview $record): void {
                        abort_unless(static::canApprove(), 403);

                        ProductReview::query()->whereKey($record->id)->whereNull('approved_at')->update([
                            'approved_at' => now(),
                            'approved_by' => auth()->id(),
                        ]);
                    }),
                DeleteAction::make()
                    ->label('Archive')
                    ->modalHeading('Archive review')
                    ->modalDescription('Hide this review from the main list while keeping its images and history.')
                    ->modalSubmitActionLabel('Archive')
                    ->successNotificationTitle('Review archived')
                    ->authorize(fn (ProductReview $record): bool => static::canViewAny() && static::canDelete($record)),
                RestoreAction::make()
                    ->label('Restore')
                    ->successNotificationTitle('Review restored')
                    ->visible(fn (ProductReview $record): bool => $record->trashed())
                    ->authorize(fn (ProductReview $record): bool => static::canViewAny() && static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected reviews')
                        ->modalHeading('Archive selected reviews')
                        ->modalDescription('Hide the selected reviews from the main list while keeping their images and history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected reviews')
                        ->modalHeading('Restore selected reviews'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProductReviews::route('/')];
    }
}
