<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWords extends ListRecords
{
    protected static string $resource = WordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('uploadImages')
                ->label('Upload Images')
                ->icon('heroicon-o-photo')
                ->url(fn() => BulkImageUpload::getUrl()),
            Action::make('uploadAudios')
                ->label('Upload Audios')
                ->icon('heroicon-o-musical-note')
                ->url(fn() => BulkAudioUpload::getUrl()),
        ];
    }
}
