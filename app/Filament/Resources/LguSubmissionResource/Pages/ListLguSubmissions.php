<?php

namespace App\Filament\Resources\LguSubmissionResource\Pages;

use App\Filament\Resources\LguSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLguSubmissions extends ListRecords
{
    protected static string $resource = LguSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}