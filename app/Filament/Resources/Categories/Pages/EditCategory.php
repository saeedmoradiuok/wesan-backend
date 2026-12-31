<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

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
        Log::info('before delete category');
    }

    protected function afterDelete(): void
    {
        Log::info('after delete category');
    }
}
