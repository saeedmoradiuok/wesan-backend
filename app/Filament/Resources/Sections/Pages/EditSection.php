<?php

namespace App\Filament\Resources\Sections\Pages;

use App\Filament\Resources\Sections\SectionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EditSection extends EditRecord
{
    protected static string $resource = SectionResource::class;

    protected array $wordFiles = [];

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
        $sectionId = $this->record->id;

        // جمع‌آوری تصاویر و صداهای تمام کلمات سکشن
        $this->wordFiles = DB::table('words')
            ->where('section_id', $sectionId)
            ->get([
                'image_path',
                'voice_path',
            ])
            ->flatMap(fn($word) => [
                $word->image_path,
                $word->voice_path,
            ])
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    protected function afterDelete(): void
    {
        if (empty($this->wordFiles)) {
            return;
        }

        // حذف تصاویر و صداهای کلمات از Disk
        Storage::disk('download')->delete($this->wordFiles);
    }
}
