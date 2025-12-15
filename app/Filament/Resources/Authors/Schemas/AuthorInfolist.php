<?php

namespace App\Filament\Resources\Authors\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AuthorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('name')
                ->label('Name'),

            TextEntry::make('usernname')
                ->label('Username'),

            ImageEntry::make('avatar')
                ->label('Avatar')
                ->disk('public')
                ->extraImgAttributes(['class' => 'rounded-lg object-contain']),

            TextEntry::make('bio')
                ->label('Bio')
                ->columnSpanFull(),
        ]);
    }
}
