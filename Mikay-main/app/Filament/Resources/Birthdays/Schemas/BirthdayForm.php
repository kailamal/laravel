<?php

namespace App\Filament\Resources\Birthdays\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BirthdayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->autofocus()
                    ->required()
                    ->maxLength(255),
                DatePicker::make('birth_date')
                    ->required(),
            ]);
    }
}
