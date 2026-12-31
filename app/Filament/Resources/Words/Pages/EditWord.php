<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditWord extends EditRecord
{
    protected static string $resource = WordResource::class;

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
        // جمع‌آوری مسیر تصویر و صدای کلمه
        $this->filesToDelete = array_filter([
            $this->record->image_path,
            $this->record->voice_path,
        ]);
    }

    protected function afterDelete(): void
    {
        if (empty($this->filesToDelete)) {
            return;
        }

        // حذف تصویر و صدای کلمه از Disk
        Storage::disk('download')->delete($this->filesToDelete);
    }
}
