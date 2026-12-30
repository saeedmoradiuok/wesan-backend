<?php

namespace App\Filament\Resources\WordSkills\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class WordSkillInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('userCourse.id')
                    ->label('User course'),
                TextEntry::make('word.title')
                    ->label('Word'),
                TextEntry::make('pronunciation_skill')
                    ->numeric(),
                TextEntry::make('meaning_skill')
                    ->numeric(),
                TextEntry::make('spelling_skill')
                    ->numeric(),
                TextEntry::make('review_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
