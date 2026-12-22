<?php

namespace App\Filament\Resources\DramaNotes\Pages;

use App\Filament\Resources\DramaNotes\DramaNoteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDramaNotes extends ManageRecords
{
    protected static string $resource = DramaNoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
