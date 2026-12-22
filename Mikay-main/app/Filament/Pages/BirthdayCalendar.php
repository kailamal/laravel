<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Birthdays\BirthdayResource;
use App\Models\Birthday;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Livewire\Attributes\Locked;

class BirthdayCalendar extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 3;

    #[Locked]
    public string $month;

    public function mount(): void
    {
        $month = request()->query('month');
        $this->month = is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $month)
            ? $month
            : CarbonImmutable::today('Asia/Manila')->format('Y-m');
    }

    private function firstDay(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->month.'-01', 'Asia/Manila');
    }

    public function getHeading(): string
    {
        return $this->firstDay()->format('F Y');
    }

    protected function getHeaderActions(): array
    {
        $first = $this->firstDay();

        return [
            Action::make('previous')->label('Previous month')->iconButton()->icon(Heroicon::OutlinedChevronLeft)
                ->color('gray')->url(static::getUrl(['month' => $first->subMonth()->format('Y-m')])),
            Action::make('today')->color('gray')->url(static::getUrl()),
            Action::make('next')->label('Next month')->iconButton()->icon(Heroicon::OutlinedChevronRight)
                ->color('gray')->url(static::getUrl(['month' => $first->addMonth()->format('Y-m')])),
            Action::make('newBirthday')->label('Add birthday')->icon(Heroicon::OutlinedPlus)->url(BirthdayResource::getUrl('create')),
        ];
    }

    public function content(Schema $schema): Schema
    {
        $first = $this->firstDay();
        $birthdays = Birthday::where('birth_date', 'like', $first->format('%-m-%'))
            ->where('birth_date', '<=', $first->endOfMonth()->toDateString())
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Birthday $birthday): string => $birthday->anniversary($first->year)->toDateString());

        $cells = [];
        $agenda = [];
        $count = 0;
        foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday) {
            $cells[] = Text::make($weekday)->extraAttributes(['class' => 'calendar-weekday']);
        }

        $last = $first->endOfMonth()->endOfWeek(CarbonImmutable::SATURDAY);
        for ($date = $first->startOfWeek(CarbonImmutable::SUNDAY); $date <= $last; $date = $date->addDay()) {
            $key = $date->toDateString();
            $today = $date->isToday() && $date->isSameMonth($first);

            $items = [
                Text::make($date->format('j'))->extraAttributes([
                    'class' => 'calendar-number',
                    'data-weekday' => $date->format('D'),
                    'aria-current' => $today ? 'date' : 'false',
                ]),
            ];

            foreach ($birthdays->get($key, []) as $birthday) {
                $count++;
                $url = BirthdayResource::getUrl('view', ['record' => $birthday]);
                $items[] = TextEntry::make('birthday_'.$birthday->id)
                    ->hiddenLabel()
                    ->state($birthday->name)
                    ->url($url)
                    ->icon(Heroicon::OutlinedCake)
                    ->extraAttributes(['class' => 'calendar-event']);

                $agenda[] = TextEntry::make('agenda_'.$birthday->id)
                    ->hiddenLabel()
                    ->state($date->format('D, M j').' - '.$birthday->name)
                    ->url($url)
                    ->icon(Heroicon::OutlinedCake)
                    ->extraAttributes(['class' => 'calendar-event']);
            }

            $cells[] = Group::make($items)->gap(false)->extraAttributes([
                'class' => Arr::toCssClasses([
                    'calendar-day',
                    'is-outside' => ! $date->isSameMonth($first),
                    'is-weekend' => $date->isWeekend(),
                    'is-today' => $today,
                    'has-birthdays' => $birthdays->has($key),
                ]),
                'role' => 'group',
                'aria-label' => $date->format('l, F j, Y'),
                'data-date' => $key,
            ]);
        }

        return $schema->components([
            Group::make([
                Grid::make(['default' => 7])->gap(false)->schema($cells)
                    ->extraAttributes(['class' => 'calendar-grid']),
                Text::make(match ($count) {
                    0 => 'No birthdays in '.$first->format('F'),
                    1 => '1 birthday in '.$first->format('F'),
                    default => $count.' birthdays in '.$first->format('F'),
                })->extraAttributes(['class' => 'calendar-summary']),
                Group::make($agenda)->gap(false)->visible($count > 0)
                    ->extraAttributes(['class' => 'calendar-agenda']),
            ])->gap(false)->extraAttributes(['class' => 'birthday-calendar']),
        ]);
    }
}
