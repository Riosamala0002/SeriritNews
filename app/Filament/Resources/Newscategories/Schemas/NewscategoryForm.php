<?php

namespace App\Filament\Resources\Newscategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set; 
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class NewscategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))   
                    ->required(),
                TextInput::make('slug')
                    ->readOnly(),
                    
            ]);
    }
}
