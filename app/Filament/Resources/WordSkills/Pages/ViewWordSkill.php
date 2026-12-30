<?php

namespace App\Filament\Resources\WordSkills\Pages;

use App\Filament\Resources\WordSkills\WordSkillResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWordSkill extends ViewRecord
{
    protected static string $resource = WordSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
