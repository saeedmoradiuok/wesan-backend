<?php

namespace App\Filament\Resources\Words\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class WordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('section.title')
                    ->label('Section'),
                TextEntry::make('title'),
                TextEntry::make('pronunciation'),
                TextEntry::make('translation'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('part_of_speech'),
                TextEntry::make('voice_path'),
                ImageEntry::make('image_path')->disk('download'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
