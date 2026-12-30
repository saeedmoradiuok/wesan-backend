<?php

namespace App\Filament\Resources\Words\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class WordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section_id')
                    ->relationship('section', 'title')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('pronunciation')
                    ->required(),
                TextInput::make('translation')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('part_of_speech')
                    ->required(),
            ]);
    }
}
