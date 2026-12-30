<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class BulkAudioUpload extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string $resource = WordResource::class;

    protected string $view = 'filament.resources.words.pages.bulk-audio-upload';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('audios')
                    ->label('انتخاب فایل‌های صوتی')
                    ->multiple()
                    ->panelLayout('grid')
                    ->maxFiles(100)
                    ->maxSize(20480)
                    ->acceptedFileTypes([
                        'audio/mpeg',
                        'audio/wav',
                        'audio/x-wav',
                        'audio/ogg',
                        'audio/mp4',
                        'audio/aac',
                        'audio/flac',
                    ])
                    ->disk('download')
                    ->directory('words/audios')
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

        $audios = $data['audios'] ?? [];

        $savedCount = 0;

        foreach ($audios as $audio) {
            if (! $audio instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                continue;
            }

            $originalName = basename($audio->getClientOriginalName());

            if (
                $originalName === '' ||
                ! in_array(strtolower($audio->getClientOriginalExtension()), [
                    'mp3',
                    'wav',
                    'ogg',
                    'm4a',
                    'aac',
                    'flac',
                ])
            ) {
                continue;
            }

            $disk->putFileAs(
                'words/audios',
                $audio,
                $originalName
            );

            $savedCount++;
        }

        $this->form->fill();

        Notification::make()
            ->title("فایل صوتی ذخیره شد.")
            ->success()
            ->send();
    }
}
