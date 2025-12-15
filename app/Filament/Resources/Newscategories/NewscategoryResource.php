<?php

namespace App\Filament\Resources\Newscategories;

use App\Filament\Resources\Newscategories\Pages\CreateNewscategory;
use App\Filament\Resources\Newscategories\Pages\EditNewscategory;
use App\Filament\Resources\Newscategories\Pages\ListNewscategories;
use App\Filament\Resources\Newscategories\Pages\ViewNewscategory;
use App\Filament\Resources\Newscategories\Schemas\NewscategoryForm;
use App\Filament\Resources\Newscategories\Schemas\NewscategoryInfolist;
use App\Filament\Resources\Newscategories\Tables\NewscategoriesTable;
use App\Models\Newscategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NewscategoryResource extends Resource
{

     public static function canCreate(): bool
    {
        return auth()->user()->isAdmin();
    }
    protected static ?string $model = Newscategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Tag;


    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return NewscategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NewscategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewscategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewscategories::route('/'),
            'create' => CreateNewscategory::route('/create'),
            'view' => ViewNewscategory::route('/{record}'),
            'edit' => EditNewscategory::route('/{record}/edit'),
        ];
    }
}
