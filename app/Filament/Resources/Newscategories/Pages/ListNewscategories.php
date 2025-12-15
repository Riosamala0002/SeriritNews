<?php

namespace App\Filament\Resources\Newscategories\Pages;

use App\Filament\Resources\Newscategories\NewscategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewscategories extends ListRecords
{
    protected static string $resource = NewscategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
