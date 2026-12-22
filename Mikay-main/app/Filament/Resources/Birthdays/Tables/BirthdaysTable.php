<?php

namespace App\Filament\Resources\Birthdays\Tables;

use App\Filament\Resources\Birthdays\BirthdayResource;
use App\Models\Birthday;
use Carbon\CarbonImmutable;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BirthdaysTable
{
    public static function configure(Table $table): Table
    {
        $today = CarbonImmutable::today('Asia/Manila');

        return $table
            ->defaultSort(fn (Builder $query): Builder => $query
                ->orderByRaw('case when birth_date > ? then substr(birth_date, 1, 4) when substr(birth_date, 6, 5) < ? then ? else ? end', [
                    $today->toDateString(), $today->format('m-d'), $today->addYear()->format('Y'), $today->format('Y'),
                ])
                ->orderByRaw('substr(birth_date, 6, 5)')
                ->orderBy('name'))
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('reminder')
                    ->state(fn (Birthday $record): string => $record->reminder())
                    ->color(fn (string $state): string => $state === 'Today' ? 'success' : 'primary'),
                TextColumn::make('next_birthday')
                    ->state(fn (Birthday $record): string => $record->nextBirthday()->format('F j, Y')),
                TextColumn::make('birth_date')->date()->sortable(),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit')
                    ->url(fn (Birthday $record): string => BirthdayResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make()->iconButton()->tooltip('Delete'),
            ]);
    }
}
