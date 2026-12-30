<?php

namespace App\Filament\Resources\Sections\Actions;

use App\Models\Section;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\DB;

class AddWordsAction
{
    public static function make(): Action
    {
        return Action::make('addWords')
            ->label('Add Words')
            ->icon('heroicon-o-plus')
            ->color('success')
            ->schema([
                Textarea::make('words_json')
                    ->label('Words JSON')
                    ->rows(15)
                    ->required()
                    ->columnSpanFull(),
            ])
            ->action(function (array $data, Section $record) {

                $words = json_decode($data['words_json'], true);

                DB::transaction(function () use ($words, $record) {

                    foreach ($words as $word) {

                        $record->words()->create([
                            'title' => $word['title'],
                            'pronunciation' => $word['pronunciation'],
                            'translation' => $word['translation'],
                            'description' => $word['description'],
                            'part_of_speech' => $word['part_of_speech'],
                            'voice_path' => $word['voice_path'],
                            'image_path' => $word['image_path'],
                        ]);
                    }
                });
            });
    }
}
