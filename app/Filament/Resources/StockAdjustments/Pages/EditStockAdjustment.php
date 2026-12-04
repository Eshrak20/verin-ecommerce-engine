<?php

namespace App\Filament\Resources\StockAdjustments\Pages;

use App\Filament\Resources\Pages\BaseEditRecord;
use App\Filament\Resources\StockAdjustments\StockAdjustmentResource;
use App\Models\User;
use App\Services\StockAdjustmentApprovalService;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Illuminate\Auth\Access\AuthorizationException;
use RuntimeException;

class EditStockAdjustment extends BaseEditRecord
{
    protected static string $resource = StockAdjustmentResource::class;

    /**
     * Only pending adjustments may be edited.
     */
    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        abort_unless(
            $this->record->status === 'pending',
            403,
            'Only pending stock adjustments can be edited.'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Approve Adjustment')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Approve Stock Adjustment')
                ->modalDescription(
                    'Approving this adjustment will update stock quantities. This action cannot be undone.'
                )
                ->visible(function (): bool {
                    $user = auth()->user();

                    return $this->record->status === 'pending'
                        && AuthorizesPermissions::check(
                            $user instanceof User ? $user : null,
                            'stock_adjustments.approve'
                        );
                })
                ->action(function (
                    StockAdjustmentApprovalService $approvalService
                ): void {
                    try {
                        $approvalService->approve($this->record);

                        Notification::make()
                            ->title('Stock adjustment approved')
                            ->body(
                                'Stock movement has been created successfully.'
                            )
                            ->success()
                            ->send();

                        $this->redirect(
                            StockAdjustmentResource::getUrl('index')
                        );
                    } catch (AuthorizationException $exception) {
                        Notification::make()
                            ->title('Approval not allowed')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    } catch (RuntimeException $exception) {
                        Notification::make()
                            ->title('Stock adjustment failed')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            DeleteAction::make()
                ->visible(function (): bool {
                    $user = auth()->user();

                    if (
                        ! $user instanceof User
                        || $this->record->status !== 'pending'
                    ) {
                        return false;
                    }

                    $isSuperAdmin = $user->hasRole(
                        config('rbac.super_admin_role')
                    );

                    $isCreator = (int) $this->record->created_by
                        === (int) $user->id;

                    return $isSuperAdmin || $isCreator;
                }),
        ];
    }

    /**
     * Recheck status immediately before saving.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        abort_unless(
            $this->record->fresh()?->status === 'pending',
            403,
            'This stock adjustment is no longer editable.'
        );

        $data['updated_by'] = auth()->id();

        return $data;
    }
}