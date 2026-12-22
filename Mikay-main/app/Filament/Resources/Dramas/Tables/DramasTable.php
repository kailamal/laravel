<?php

namespace App\Filament\Resources\Dramas\Tables;

use App\Filament\Resources\Dramas\Pages\ManageDramas;
use App\Models\Drama;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DramasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->recordTitleAttribute('title')
            ->emptyStateHeading('No dramas here yet')
            ->emptyStateDescription('Add a drama or try another tab or filter.')
            ->columns([
                ImageColumn::make('poster')
                    ->state(fn (Drama $record): ?string => $record->poster ? asset('posters/'.$record->poster) : null)
                    ->imageWidth(60)->imageHeight(90)
                    ->extraImgAttributes(['style' => 'border-radius: 6px']),
                TextColumn::make('title')
                    ->weight('bold')
                    ->wrap()
                    ->searchable()
                    ->sortable()
                    ->description(fn (Drama $record): string => $record->genre),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Drama::STATUSES[$state])
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'watching' => 'primary',
                        'paused' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('episodes_watched')
                    ->label('Episodes')
                    ->formatStateUsing(fn (Drama $record): string => "{$record->episodes_watched} / {$record->total_episodes}"),
                TextColumn::make('rating')
                    ->sortable()
                    ->color('warning')
                    ->placeholder('Unrated')
                    ->formatStateUsing(fn (int $state): string => str_repeat('★', $state)),
                TextColumn::make('review')->searchable()->wrap()
                    ->limit(fn (ManageDramas $livewire): ?int => $livewire->activeTab === 'reviews' ? null : 80)
                    ->placeholder('No review'),
            ])
            ->filters([
                SelectFilter::make('genre')
                    ->options(Drama::genreOptions()),
                SelectFilter::make('status')
                    ->options(Drama::STATUSES),
            ])
            ->recordActions([
                Action::make('watch')
                    ->icon('heroicon-o-play-circle')
                    ->iconButton()
                    ->tooltip('Open watch link')
                    ->visible(fn (Drama $record): bool => filled($record->watch_url))
                    ->url(fn (Drama $record): ?string => $record->watch_url)
                    ->openUrlInNewTab(),
                Action::make('advance')->label('+1 episode')
                    ->visible(fn (Drama $record): bool => in_array($record->status, ['planned', 'watching'], true))
                    ->action(function (Drama $record): void {
                        $record->episodes_watched++;
                        $record->save();
                    }),
                EditAction::make()
                    ->modalHeading('Edit drama & review')
                    ->iconButton()
                    ->tooltip('Edit drama & review'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Remove from watchlist'),
            ]);
    }
}
