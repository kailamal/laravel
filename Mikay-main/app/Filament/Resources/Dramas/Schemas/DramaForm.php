<?php

namespace App\Filament\Resources\Dramas\Schemas;

use App\Models\Drama;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DramaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            Select::make('genre')
                ->options(Drama::genreOptions())
                ->required(),
            Select::make('status')
                ->options(Drama::STATUSES)
                ->default('planned')
                ->required(),
            TextInput::make('episodes_watched')
                ->integer()
                ->minValue(0)
                ->lte('total_episodes')
                ->default(0)
                ->required(),
            TextInput::make('total_episodes')
                ->integer()
                ->minValue(1)
                ->maxValue(99999)
                ->required()
                ->helperText('Completing a drama marks all episodes watched.'),
            TextInput::make('watch_url')
                ->label('Watch link')
                ->placeholder('https://')
                ->rules(['url:http,https'])
                ->maxLength(2048),
            Select::make('rating')
                ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])
                ->placeholder('Not rated'),
            Textarea::make('review')
                ->label('Private review')
                ->placeholder('What stood out to you?')
                ->rows(4)
                ->maxLength(5000)
                ->columnSpanFull(),
        ]);
    }
}
