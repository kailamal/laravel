<?php

namespace App\Filament\Resources\WatchSessions;

use App\Filament\Resources\Dramas\DramaResource;
use App\Filament\Resources\WatchSessions\Pages\ManageWatchSessions;
use App\Models\WatchSession;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WatchSessionResource extends Resource
{
    protected static ?string $model = WatchSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?int $navigationSort = 6;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereRelation('drama', 'user_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            DramaResource::dramaSelect(),
            DatePicker::make('watched_on')
                ->default(today())
                ->maxDate(today())
                ->required(),
            TextInput::make('minutes')
                ->integer()
                ->minValue(1)
                ->maxValue(1440)
                ->required(),
            TextInput::make('platform')
                ->placeholder('YouTube')
                ->maxLength(255)
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('watched_on', 'desc')
            ->columns([
                TextColumn::make('drama.title')
                    ->label('Drama')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('watched_on')
                    ->date()
                    ->sortable(),
                TextColumn::make('minutes')
                    ->suffix(' min')
                    ->sortable(),
                TextColumn::make('platform')->searchable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageWatchSessions::route('/'),
        ];
    }
}
