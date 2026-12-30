<?php

namespace App\Filament\Resources\WordSkills\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WordSkillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('userCourse.id')
                    ->searchable(),
                TextColumn::make('word.title')
                    ->searchable(),
                TextColumn::make('pronunciation_skill')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('meaning_skill')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('spelling_skill')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('review_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
