<?php

namespace App\Filament\Resources\Newscategories\Pages;

use App\Filament\Resources\Newscategories\NewscategoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNewscategory extends ViewRecord
{
    protected static string $resource = NewscategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
