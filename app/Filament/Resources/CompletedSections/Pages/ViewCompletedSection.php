<?php

namespace App\Filament\Resources\CompletedSections\Pages;

use App\Filament\Resources\CompletedSections\CompletedSectionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompletedSection extends ViewRecord
{
    protected static string $resource = CompletedSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
