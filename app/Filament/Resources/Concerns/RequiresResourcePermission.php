<?php

namespace App\Filament\Resources\Concerns;

use App\Models\User;
use App\Support\Rbac\AuthorizesPermissions;
use Illuminate\Database\Eloquent\Model;

trait RequiresResourcePermission
{
    public static function canViewAny(): bool
    {
        return static::allows('view');
    }

    public static function canCreate(): bool
    {
        return static::allows('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::allows('edit');
    }

    public static function canDelete(Model $record): bool
    {
        return static::allows('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::allows('delete');
    }

    public static function canRestore(Model $record): bool
    {
        return static::allows('delete');
    }

    public static function canRestoreAny(): bool
    {
        return static::allows('delete');
    }

    public static function canView(Model $record): bool
    {
        return static::allows('view');
    }

    protected static function allows(string $action): bool
    {
        $user = auth()->user();

        return AuthorizesPermissions::check($user instanceof User ? $user : null, static::permissionResource().'.'.$action);
    }

    protected static function permissionResource(): string
    {
        return property_exists(static::class, 'permissionResource') && is_string(static::$permissionResource)
            ? static::$permissionResource
            : str(static::getModelLabel())->plural()->snake()->toString();
    }
}
