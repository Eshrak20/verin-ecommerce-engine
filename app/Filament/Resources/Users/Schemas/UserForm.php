<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use App\Support\Rbac\AuthorizesPermissions;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->dehydrated(fn(?string $state): bool => filled($state))
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                            DateTimePicker::make('email_verified_at')
                            ->label('Email verified at')
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d M, Y h:i A')
                            ->required()
                            ->suffixAction(
                                Action::make('today')
                                    ->label('Today')
                                    ->icon('heroicon-o-calendar-days')
                                    ->tooltip('Set to today')
                                    ->action(
                                        fn($set) => $set(
                                            'email_verified_at',
                                            now()
                                        )
                                    )
                            ),
                    ])
                    ->columns(2),

                Section::make('Roles')
                    ->schema([
                        Select::make('roles')
                            ->relationship('roles', 'name', fn(Builder $query): Builder => static::roleQuery($query))
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->disabled(fn(?User $record): bool => ! static::canAssignRoles($record))
                            ->helperText('Only users with users.assign_roles can change roles.'),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function roleQuery(Builder $query): Builder
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $user->hasRole(config('rbac.super_admin_role'))) {
            $query->where('name', '!=', config('rbac.super_admin_role'));
        }

        return $query->where('guard_name', config('rbac.guard'))->orderBy('name');
    }

    private static function canAssignRoles(?User $record): bool
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return false;
        }

        if ($record instanceof User && $user->is($record)) {
            return false;
        }

        return AuthorizesPermissions::check($user, 'users.assign_roles');
    }
}
