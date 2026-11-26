<?php

namespace App\Filament\Resources\ProjectRequirementResource\Pages;

use App\Filament\Resources\ProjectRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectRequirements extends ListRecords
{
    protected static string $resource = ProjectRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}