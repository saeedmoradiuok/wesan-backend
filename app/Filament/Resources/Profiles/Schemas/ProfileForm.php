<?php

namespace App\Filament\Resources\Profiles\Schemas;

use App\Models\UserCourse;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'mobile')
                    ->required(),
                Select::make('active_user_course_id')
                    ->label('active course')
                    ->options(function ($get) {
                        $userId = $get('user_id');

                        if (!$userId) {
                            return [];
                        }

                        return UserCourse::query()
                            ->where('user_id', $userId)
                            ->with('course')
                            ->get()
                            ->pluck('course.title', 'id')
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->nullable(),
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
