<?php

namespace App\Filament\Resources\Words\Tables;

use App\Models\Word;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WordsTable
{
    public static function configure(Table $table): Table
    {
        // مسیر فایل‌های کلمات انتخاب‌شده
        $filesToDelete = [];

        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('image')
                    ->disk('download'),

                TextColumn::make('title')
                    ->searchable(),

                TextColumn::make('pronunciation')
                    ->searchable(),

                TextColumn::make('translation')
                    ->searchable(),

                TextColumn::make('part_of_speech')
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

                Action::make('uploadImage')
                    ->label('Upload Image')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('replacement_image')
                            ->label('New Image')
                            ->image()
                            ->disk('download')
                            ->directory('temporary/word-images')
                            ->required(),
                    ])
                    ->action(function (array $data, Word $record): void {
                        $disk = Storage::disk('download');

                        $oldPath = $record->image_path;
                        $newPath = $data['replacement_image'];

                        $contents = $disk->get($newPath);

                        if (! $disk->put($oldPath, $contents)) {
                            throw new \RuntimeException(
                                'Image replacement failed.'
                            );
                        }

                        $disk->delete($newPath);
                    })
                    ->modalHeading('Replace Word Image')
                    ->modalSubmitActionLabel('Replace Image')
                    ->successNotificationTitle('Image replaced successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([

                    DeleteBulkAction::make()

                        ->before(function (Collection $selectedRecords) use (&$filesToDelete): void {

                            // جمع‌آوری تصاویر و صداهای کلمات انتخاب‌شده
                            $filesToDelete = $selectedRecords
                                ->flatMap(fn(Word $word) => [
                                    $word->image_path,
                                    $word->voice_path,
                                ])
                                ->filter()
                                ->unique()
                                ->values()
                                ->all();
                        })

                        ->after(function () use (&$filesToDelete): void {

                            if (empty($filesToDelete)) {
                                return;
                            }

                            // حذف فایل‌ها بعد از Commit موفق
                            DB::afterCommit(function () use (&$filesToDelete): void {
                                Storage::disk('download')->delete($filesToDelete);
                            });
                        }),
                ]),
            ]);
    }
}
