<?php

namespace App\Filament\Resources\WordSkills\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WordSkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_course_id')
                    ->relationship('userCourse', 'id')
                    ->required(),
                Select::make('word_id')
                    ->relationship('word', 'title')
                    ->required(),
                TextInput::make('pronunciation_skill')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('meaning_skill')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('spelling_skill')
                    ->required()
                    ->numeric()
                    ->default(0),
                DateTimePicker::make('review_at')
                    ->required(),
            ]);
    }
}
