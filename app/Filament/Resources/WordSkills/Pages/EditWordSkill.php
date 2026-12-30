<?php

namespace App\Filament\Resources\WordSkills\Pages;

use App\Filament\Resources\WordSkills\WordSkillResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditWordSkill extends EditRecord
{
    protected static string $resource = WordSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
