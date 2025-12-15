<?php

namespace App\Filament\Resources\Newscategories\Pages;

use App\Filament\Resources\Newscategories\NewscategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNewscategory extends CreateRecord
{
    protected static string $resource = NewscategoryResource::class;
}
