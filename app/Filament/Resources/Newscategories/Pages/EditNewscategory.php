<?php

namespace App\Filament\Resources\Newscategories\Pages;

use App\Filament\Resources\Newscategories\NewscategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditNewscategory extends EditRecord
{
    protected static string $resource = NewscategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
