<?php

namespace App\Filament\Resources\WordSkills;

use App\Filament\Resources\WordSkills\Pages\CreateWordSkill;
use App\Filament\Resources\WordSkills\Pages\EditWordSkill;
use App\Filament\Resources\WordSkills\Pages\ListWordSkills;
use App\Filament\Resources\WordSkills\Pages\ViewWordSkill;
use App\Filament\Resources\WordSkills\Schemas\WordSkillForm;
use App\Filament\Resources\WordSkills\Schemas\WordSkillInfolist;
use App\Filament\Resources\WordSkills\Tables\WordSkillsTable;
use App\Models\WordSkill;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WordSkillResource extends Resource
{
    protected static ?string $model = WordSkill::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'word skills';

    public static function form(Schema $schema): Schema
    {
        return WordSkillForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WordSkillInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WordSkillsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWordSkills::route('/'),
            'create' => CreateWordSkill::route('/create'),
            'view' => ViewWordSkill::route('/{record}'),
            'edit' => EditWordSkill::route('/{record}/edit'),
        ];
    }
}
