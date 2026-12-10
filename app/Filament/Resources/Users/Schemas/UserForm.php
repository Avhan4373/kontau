<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->mutateStateForValidationUsing(fn (?string $state) => filled($state) ? mb_strtolower($state) : $state)
                    ->mutateDehydratedStateUsing(fn (?string $state) => filled($state) ? mb_strtolower($state) : $state),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->saved(fn (?string $state): bool => filled($state))
                    ->helperText('Kosongkan untuk mempertahankan password lama.'),
            ]);
    }
}
