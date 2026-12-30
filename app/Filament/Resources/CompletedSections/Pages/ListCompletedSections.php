<?php

namespace App\Filament\Resources\CompletedSections\Pages;

use App\Filament\Resources\CompletedSections\CompletedSectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompletedSections extends ListRecords
{
    protected static string $resource = CompletedSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
