<?php

namespace App\Filament\Resources\CompletedSections;

use App\Filament\Resources\CompletedSections\Pages\CreateCompletedSection;
use App\Filament\Resources\CompletedSections\Pages\EditCompletedSection;
use App\Filament\Resources\CompletedSections\Pages\ListCompletedSections;
use App\Filament\Resources\CompletedSections\Pages\ViewCompletedSection;
use App\Filament\Resources\CompletedSections\Schemas\CompletedSectionForm;
use App\Filament\Resources\CompletedSections\Schemas\CompletedSectionInfolist;
use App\Filament\Resources\CompletedSections\Tables\CompletedSectionsTable;
use App\Models\CompletedSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompletedSectionResource extends Resource
{
    protected static ?string $model = CompletedSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'completed sections';

    public static function form(Schema $schema): Schema
    {
        return CompletedSectionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CompletedSectionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompletedSectionsTable::configure($table);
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
            'index' => ListCompletedSections::route('/'),
            'create' => CreateCompletedSection::route('/create'),
            'view' => ViewCompletedSection::route('/{record}'),
            'edit' => EditCompletedSection::route('/{record}/edit'),
        ];
    }
}
