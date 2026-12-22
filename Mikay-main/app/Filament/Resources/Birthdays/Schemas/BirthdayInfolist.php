<?php

namespace App\Filament\Resources\Birthdays\Schemas;

use App\Models\Birthday;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BirthdayInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('birth_date')->date(),
                TextEntry::make('next_birthday')
                    ->state(fn (Birthday $record): string => $record->nextBirthday()->format('F j, Y')),
                TextEntry::make('reminder')
                    ->state(fn (Birthday $record): string => $record->reminder()),
            ]);
    }
}
