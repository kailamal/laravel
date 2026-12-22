<?php

namespace App\Filament\Resources\Birthdays;

use App\Filament\Resources\Birthdays\Pages\CreateBirthday;
use App\Filament\Resources\Birthdays\Pages\EditBirthday;
use App\Filament\Resources\Birthdays\Pages\ListBirthdays;
use App\Filament\Resources\Birthdays\Pages\ViewBirthday;
use App\Filament\Resources\Birthdays\Schemas\BirthdayForm;
use App\Filament\Resources\Birthdays\Schemas\BirthdayInfolist;
use App\Filament\Resources\Birthdays\Tables\BirthdaysTable;
use App\Models\Birthday;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BirthdayResource extends Resource
{
    protected static ?string $model = Birthday::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BirthdayForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BirthdayInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BirthdaysTable::configure($table);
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
            'index' => ListBirthdays::route('/'),
            'create' => CreateBirthday::route('/create'),
            'view' => ViewBirthday::route('/{record}'),
            'edit' => EditBirthday::route('/{record}/edit'),
        ];
    }
}
