<?php

namespace App\Filament\Resources\Dramas\Pages;

use App\Filament\Resources\Dramas\DramaResource;
use App\Models\Drama;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ManageDramas extends ManageRecords
{
    protected static string $resource = DramaResource::class;

    protected static ?string $title = 'My drama watchlist';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add drama')
                ->modalHeading('Add to watchlist')
                ->createAnother(false)
                ->using(function (array $data): Drama {
                    return auth()->user()->dramas()->create($data);
                }),
        ];
    }

    public function getTabs(): array
    {
        $counts = DramaResource::getEloquentQuery()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tabs = ['all' => Tab::make('All dramas')->badge($counts->sum())];

        foreach (['watching', 'planned', 'completed'] as $status) {
            $tabs[$status] = Tab::make(Drama::STATUSES[$status])
                ->badge($counts[$status] ?? 0)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', $status));
        }

        $tabs['reviews'] = Tab::make('My reviews')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNotNull('review'));

        return $tabs;
    }
}
