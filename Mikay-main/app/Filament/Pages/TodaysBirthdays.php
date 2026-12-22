<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Birthdays\Tables\BirthdaysTable;
use App\Models\Birthday;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TodaysBirthdays extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = "Today's Birthdays";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCake;

    protected static ?int $navigationSort = 1;

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        $today = CarbonImmutable::today('Asia/Manila');
        $birthdays = Birthday::query()
            ->where('birth_date', '<=', $today->toDateString())
            ->where(function (Builder $query) use ($today): void {
                $query->where('birth_date', 'like', $today->format('%-m-d'));

                if ($today->format('m-d') === '02-28' && ! $today->isLeapYear()) {
                    $query->orWhere('birth_date', 'like', '%-02-29');
                }
            });

        return BirthdaysTable::configure($table)
            ->query($birthdays)
            ->heading($today->format('l, F j, Y'))
            ->emptyStateHeading('No birthdays today');
    }
}
