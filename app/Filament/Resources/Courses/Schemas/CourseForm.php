<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'title')
                    ->default(null),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('download')
                    ->directory('courses')
                    ->getUploadedFileNameForStorageUsing(
                        fn($file): string => (string) \Illuminate\Support\Str::uuid()
                            . '.' . $file->getClientOriginalExtension()
                    ),
                Toggle::make('is_premium')
                    ->required(),
                Toggle::make('published')
                    ->required(),
            ]);
    }
}
