<?php

namespace App\Filament\Resources\Lessons\Pages;

use App\Filament\Resources\Lessons\LessonResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLesson extends EditRecord
{
    protected static string $resource = LessonResource::class;
    protected ?string $oldImage = null;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $this->oldImage = $this->record->image_path;
    }

    protected function afterSave(): void
    {
        $newImage = $this->record->image_path;

        if ($this->oldImage && $this->oldImage !== $newImage) {
            \Illuminate\Support\Facades\Storage::disk('download')
                ->delete($this->oldImage);
        }
    }
}
