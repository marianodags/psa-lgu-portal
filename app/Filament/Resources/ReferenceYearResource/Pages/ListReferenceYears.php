<?php

namespace App\Filament\Resources\ReferenceYearResource\Pages;

use App\Filament\Resources\ReferenceYearResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReferenceYears extends ListRecords
{
    protected static string $resource = ReferenceYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}