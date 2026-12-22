<?php

namespace App\Filament\Resources\DramaNotes;

use App\Filament\Resources\DramaNotes\Pages\ManageDramaNotes;
use App\Filament\Resources\Dramas\DramaResource;
use App\Models\DramaNote;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DramaNoteResource extends Resource
{
    protected static ?string $model = DramaNote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?int $navigationSort = 7;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereRelation('drama', 'user_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            DramaResource::dramaSelect(),
            TextInput::make('title')
                ->maxLength(255)
                ->required()
                ->columnSpanFull(),
            Textarea::make('body')
                ->label('Note')
                ->rows(5)
                ->maxLength(5000)
                ->required()
                ->columnSpanFull(),
            Toggle::make('is_spoiler')
                ->label('Hide spoiler in list')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('drama.title')
                    ->label('Drama')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('title')->searchable(),
                TextColumn::make('body')
                    ->label('Note')
                    ->limit(60)
                    ->formatStateUsing(fn (string $state, DramaNote $record): string => $record->is_spoiler ? 'Spoiler hidden' : $state),
                IconColumn::make('is_spoiler')
                    ->label('Spoiler')
                    ->boolean(),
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
            'index' => ManageDramaNotes::route('/'),
        ];
    }
}
