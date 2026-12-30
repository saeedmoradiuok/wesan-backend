<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Notifications\Notification;

class BulkImageUpload extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string $resource = WordResource::class;

    protected string $view = 'filament.resources.words.pages.bulk-image-upload';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('images')
                    ->label('انتخاب تصاویر')
                    ->image()
                    ->multiple()
                    ->panelLayout('grid')
                    ->maxFiles(100)
                    ->maxSize(10240)
                    ->disk('download')
                    ->directory('words/images')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->required(),
            ])
            ->statePath('data');
    }


    public function save(): void
    {
        $data = $this->form->getState();

        $disk = \Illuminate\Support\Facades\Storage::disk('download');

        $images = $data['images'] ?? [];

        $savedCount = 0;

        foreach ($images as $image) {
            if (! $image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                continue;
            }

            $originalName = basename($image->getClientOriginalName());

            if (
                $originalName === '' ||
                ! in_array(strtolower($image->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif'])
            ) {
                continue;
            }

            $disk->putFileAs(
                'words/images',
                $image,
                $originalName
            );

            $savedCount++;
        }

        $this->form->fill();

        Notification::make()
            ->title("تصویر ذخیره شد.")
            ->success()
            ->send();
    }
}
