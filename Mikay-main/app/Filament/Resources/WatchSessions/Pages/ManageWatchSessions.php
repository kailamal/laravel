<?php

namespace App\Filament\Resources\WatchSessions\Pages;

use App\Filament\Resources\WatchSessions\WatchSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageWatchSessions extends ManageRecords
{
    protected static string $resource = WatchSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
