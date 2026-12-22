<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Birthdays\BirthdayResource;
use App\Filament\Resources\Birthdays\Tables\BirthdaysTable;
use App\Models\Birthday;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Dashboard extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 0;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('newBirthday')->label('Add birthday')->url(BirthdayResource::getUrl('create')),
        ];
    }

    public function content(Schema $schema): Schema
    {
        $today = CarbonImmutable::today('Asia/Manila');
        $todayCount = $upcomingCount = $monthCount = 0;
        foreach (Birthday::query()->get() as $birthday) {
            $next = $birthday->nextBirthday();
            if ($next->isToday()) {
                $todayCount++;
            } elseif ($today->diffInDays($next) <= 7) {
                $upcomingCount++;
            }
            if ($birthday->anniversary($today->year)->isSameMonth($today)) {
                $monthCount++;
            }
        }

        return $schema->components([
            Grid::make(3)->schema([
                Stat::make('Today', $todayCount)
                    ->icon(Heroicon::OutlinedClock)
                    ->description($today->format('l, F j'))
                    ->color('success'),
                Stat::make('Next 7 days', $upcomingCount)
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->description('Starting tomorrow')
                    ->url(BirthdayCalendar::getUrl()),
                Stat::make('This month', $monthCount)
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->description('All birthdays in '.$today->format('F'))
                    ->url(ThisMonth::getUrl()),
            ]),
            EmbeddedTable::make(),
        ]);
    }

    public function table(Table $table): Table
    {
        return BirthdaysTable::configure($table)
            ->query(Birthday::query())
            ->heading('Upcoming birthdays')
            ->emptyStateHeading('Add a birthday to start getting reminders');
    }
}
