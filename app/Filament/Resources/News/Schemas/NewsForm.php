<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Set; 
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Filament\Icons\Heroicon;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

use function Laravel\Prompts\select;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                select::make('author_id')
                    ->relationship('author', 'usernname')
                    ->required()
                    ->options (function (){
                        $user = auth()->user();
                        if ($user->isAdmin()) {
                            return Author::pluck('username', 'id');
                        }elseif ($user->author){
                            return [$user->author->id => $user->author->usernname];
                        }
                        return [];
                    })
                    ->default(function () {
                        $user = auth()->user();
                        return $user->author ? $user->author->id: null;

                    })
                    ->disabled(function (){
                        $user = auth()->user();
                        return !$user->isAdmin();
                    }),
                Select::make('category_id')
                    ->relationship('newscategory', 'title')
                    ->required(),
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))   
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                FileUpload::make('thumnail')
                    ->label('thumnail')
                    ->image()
                    ->directory('thumnails')
                    ->disk('public')
                    ->imagePreviewHeight('150')
                    ->required(),
                RichEditor ::make('content')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    
            ]);
    }
}
