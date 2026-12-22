<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Birthdays\Tables\BirthdaysTable;
use App\Models\Birthday;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class ThisMonth extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        $month = CarbonImmutable::today('Asia/Manila');

        return BirthdaysTable::configure($table)
            ->query(Birthday::where('birth_date', 'like', $month->format('%-m-%'))
                ->where('birth_date', '<=', $month->endOfMonth()->toDateString()))
            ->heading($month->format('F').' birthdays')
            ->emptyStateHeading('No birthdays this month');
    }
}
