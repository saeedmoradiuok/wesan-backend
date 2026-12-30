<?php

namespace App\Filament\Resources\CompletedSections\Pages;

use App\Filament\Resources\CompletedSections\CompletedSectionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCompletedSection extends EditRecord
{
    protected static string $resource = CompletedSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
