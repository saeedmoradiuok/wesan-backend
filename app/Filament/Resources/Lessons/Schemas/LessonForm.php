<?php

namespace App\Filament\Resources\Lessons\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')
                    ->relationship('course', 'title')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('download')
                    ->directory('lessons')
                    ->getUploadedFileNameForStorageUsing(
                        fn($file): string => (string) Str::uuid()
                            . '.' . $file->getClientOriginalExtension()
                    ),
                Toggle::make('published')
                    ->required(),
            ]);
    }
}
