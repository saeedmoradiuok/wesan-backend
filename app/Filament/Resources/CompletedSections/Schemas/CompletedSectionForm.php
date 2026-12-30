<?php

namespace App\Filament\Resources\CompletedSections\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CompletedSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_course_id')
                    ->relationship('userCourse', 'id')
                    ->required(),
                Select::make('section_id')
                    ->relationship('section', 'title')
                    ->required(),
            ]);
    }
}
