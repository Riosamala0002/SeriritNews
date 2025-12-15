<?php

namespace App\Filament\Resources\Authors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

use function Laravel\Prompts\select;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
             ->components([
                select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('usernname')
                    ->label('Username')
                    ->required(),

                FileUpload::make('avatar')
                    ->label('Foto Avatar')
                    ->image()
                    ->directory('avatars')
                    ->disk('public')
                    ->imagePreviewHeight('150')
                    ->required(),

                Textarea::make('bio')
                    ->label('Bio')
                    ->rows(5)
                    ->required(),
            ]);
    }
}
