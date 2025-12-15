<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Hash;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(fn (string $context): bool => $context === 'create')
                    ->minLength(8)
                    ->dehydrated(fn($state)=> filled($state))
                    ->dehydrateStateUsing(fn($state) => Hash::make($state)),
                Select::make('role')
                    ->options(['admin' => 'Admin', 'author' => 'Author'])
                    ->required()
                    ->default('author'),
                Toggle::make('email_verified_at')
                ->label('Email Terverifikasi')
                ->dehydrated(false)
                ->afterStateHydrated(function ($component, $state){
                    $component->state($state !== null);
                })
                ->dehydrateStateUsing(function ($state){
                    return $state ? now() : null;
                }),
            ]);
    }
}
