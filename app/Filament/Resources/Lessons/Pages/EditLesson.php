<?php

namespace App\Filament\Resources\Lessons\Pages;

use App\Filament\Resources\Lessons\LessonResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EditLesson extends EditRecord
{
    protected static string $resource = LessonResource::class;

    protected ?string $oldImage = null;

    protected array $wordImages = [];

    protected array $wordAudios = [];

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
        $lessonId = $this->record->id;

        // ذخیره تصویر درس
        $this->oldImage = $this->record->image_path;

        // جمع‌آوری تصاویر کلمات
        $this->wordImages = DB::table('words')
            ->join(
                'sections',
                'words.section_id',
                '=',
                'sections.id'
            )
            ->where('sections.lesson_id', $lessonId)
            ->whereNotNull('words.image_path')
            ->pluck('words.image_path')
            ->all();

        // جمع‌آوری فایل‌های صوتی کلمات
        $this->wordAudios = DB::table('words')
            ->join(
                'sections',
                'words.section_id',
                '=',
                'sections.id'
            )
            ->where('sections.lesson_id', $lessonId)
            ->whereNotNull('words.voice_path')
            ->pluck('words.voice_path')
            ->all();
    }

    protected function afterDelete(): void
    {
        // ترکیب تمام مسیرهای فایل‌ها
        $files = array_values(array_unique(array_filter([
            $this->oldImage,
            ...$this->wordImages,
            ...$this->wordAudios,
        ])));

        // حذف تمام فایل‌ها از Disk
        if (! empty($files)) {
            Storage::disk('download')->delete($files);
        }
    }

    protected function beforeSave(): void
    {
        // ذخیره مسیر تصویر قبلی قبل از ویرایش
        $this->oldImage = $this->record->image_path;
    }

    protected function afterSave(): void
    {
        $newImage = $this->record->image_path;

        // اگر تصویر تغییر کرده باشد، تصویر قبلی حذف می‌شود
        if ($this->oldImage && $this->oldImage !== $newImage) {
            Storage::disk('download')->delete($this->oldImage);
        }
    }
}
