<?php

namespace App\Filament\Resources\LguResource\Pages;

use App\Filament\Resources\LguResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLgus extends ListRecords
{
    protected static string $resource = LguResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}