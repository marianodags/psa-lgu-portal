<?php

namespace App\Filament\Resources\SubmissionProgramResource\Pages;

use App\Filament\Resources\SubmissionProgramResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubmissionPrograms extends ListRecords
{
    protected static string $resource = SubmissionProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}