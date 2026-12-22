<?php

namespace App\Filament\Resources\Dramas;

use App\Filament\Resources\Dramas\Pages\ManageDramas;
use App\Filament\Resources\Dramas\Schemas\DramaForm;
use App\Filament\Resources\Dramas\Tables\DramasTable;
use App\Models\Drama;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class DramaResource extends Resource
{
    protected static ?string $model = Drama::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'My watchlist';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    /**
     * Notes and sessions can only link to a drama on the viewer's watchlist.
     */
    public static function dramaSelect(): Select
    {
        $viewerId = auth()->id();

        return Select::make('drama_id')
            ->label('Drama')
            ->relationship(
                name: 'drama',
                titleAttribute: 'title',
                modifyQueryUsing: fn (Builder $query): Builder => $query->where('user_id', $viewerId),
            )
            ->rules([Rule::exists('dramas', 'id')->where('user_id', $viewerId)])
            ->searchable()
            ->preload()
            ->required()
            ->columnSpanFull();
    }

    public static function form(Schema $schema): Schema
    {
        return DramaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DramasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDramas::route('/'),
        ];
    }
}
