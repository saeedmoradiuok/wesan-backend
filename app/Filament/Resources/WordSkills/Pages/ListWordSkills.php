<?php

namespace App\Filament\Resources\WordSkills\Pages;

use App\Filament\Resources\WordSkills\WordSkillResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWordSkills extends ListRecords
{
    protected static string $resource = WordSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
