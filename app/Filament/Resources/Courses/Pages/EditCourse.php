<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CourseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EditCourse extends EditRecord
{
    protected static string $resource = CourseResource::class;

    protected ?string $oldImage = null;

    protected array $filesToDelete = [];

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),

            DeleteAction::make()
                ->before(fn() => $this->beforeDelete())
                ->after(fn() => $this->afterDelete()),
        ];
    }

    protected function beforeDelete(): void
    {
        $course = $this->record;

        // تصویر دوره
        $this->filesToDelete[] = $course->image_path;

        // تصاویر درس‌ها
        $lessonImages = $course->lessons()
            ->pluck('image_path')
            ->all();

        // تصاویر و صداهای کلمات
        $wordFiles = DB::table('words')
            ->join('sections', 'words.section_id', '=', 'sections.id')
            ->join('lessons', 'sections.lesson_id', '=', 'lessons.id')
            ->where('lessons.course_id', $course->id)
            ->get([
                'words.image_path',
                'words.voice_path',
            ])
            ->flatMap(fn($word) => [
                $word->image_path,
                $word->voice_path,
            ])
            ->all();

        $this->filesToDelete = array_values(array_unique(array_filter([
            ...$this->filesToDelete,
            ...$lessonImages,
            ...$wordFiles,
        ])));
    }

    protected function afterDelete(): void
    {
        if (empty($this->filesToDelete)) {
            return;
        }

        Storage::disk('download')->delete($this->filesToDelete);
    }

    protected function beforeSave(): void
    {
        $this->oldImage = $this->record->image_path;
    }

    protected function afterSave(): void
    {
        $newImage = $this->record->image_path;

        if ($this->oldImage && $this->oldImage !== $newImage) {
            Storage::disk('download')->delete($this->oldImage);
        }
    }
}
