<?php

namespace App\Filament\Resources\UserCourses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserCourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'mobile')
                    ->required(),
                Select::make('course_id')
                    ->relationship('course', 'title')
                    ->required(),
            ]);
    }
}
