<?php

namespace App\Filament\Resources\Sections\Tables;

use App\Filament\Resources\Sections\Actions\AddWordsAction;
use App\Models\Section;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SectionsTable
{
    public static function configure(Table $table): Table
    {
        $filesToDelete = [];

        return $table
            ->columns([
                TextColumn::make('lesson.title')
                    ->searchable(),

                TextColumn::make('title')
                    ->searchable(),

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
                AddWordsAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (Collection $selectedRecords) use (&$filesToDelete): void {
                            $filesToDelete = $selectedRecords
                                ->flatMap(function (Section $section) {
                                    return $section->words()
                                        ->get(['image_path', 'voice_path'])
                                        ->flatMap(fn($word) => [
                                            $word->image_path,
                                            $word->voice_path,
                                        ]);
                                })
                                ->filter()
                                ->unique()
                                ->values()
                                ->all();
                        })
                        ->after(function () use (&$filesToDelete): void {
                            if (empty($filesToDelete)) {
                                return;
                            }

                            DB::afterCommit(function () use (&$filesToDelete): void {
                                Storage::disk('download')->delete($filesToDelete);
                            });
                        }),
                ]),
            ]);
    }
}
