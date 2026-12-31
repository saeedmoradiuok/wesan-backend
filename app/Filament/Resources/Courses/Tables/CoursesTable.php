<?php

namespace App\Filament\Resources\Courses\Tables;

use App\Models\Course;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        $filesToDelete = [];

        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->disk('download'),

                TextColumn::make('category.title')
                    ->searchable(),

                TextColumn::make('title')
                    ->searchable(),

                IconColumn::make('is_premium')
                    ->boolean(),

                IconColumn::make('published')
                    ->boolean(),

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
                    DeleteBulkAction::make()
                        ->before(function (Collection $selectedRecords) use (&$filesToDelete): void {
                            $filesToDelete = $selectedRecords
                                ->flatMap(function (Course $course) {
                                    // تصویر خود دوره
                                    $files = collect([
                                        $course->image_path,
                                    ]);

                                    // تصاویر درس‌ها
                                    $lessonFiles = $course->lessons()
                                        ->with('sections.words:id,section_id,image_path,voice_path')
                                        ->get()
                                        ->flatMap(function ($lesson) {
                                            return collect([
                                                $lesson->image_path,
                                            ])->concat(
                                                $lesson->sections
                                                    ->flatMap(fn($section) => $section->words)
                                                    ->flatMap(fn($word) => [
                                                        $word->image_path,
                                                        $word->voice_path,
                                                    ])
                                            );
                                        });

                                    return $files->concat($lessonFiles);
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
