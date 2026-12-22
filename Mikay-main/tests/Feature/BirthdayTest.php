<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\ThisMonth;
use App\Filament\Resources\Birthdays\BirthdayResource;
use App\Filament\Resources\Birthdays\Pages\CreateBirthday;
use App\Filament\Resources\Birthdays\Pages\EditBirthday;
use App\Filament\Resources\Birthdays\Pages\ListBirthdays;
use App\Models\Birthday;
use App\Models\User;
use Filament\Actions\Action;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Mount the retired birthday screens only within their original test suite.
    $panel = filament()->getPanel('admin');
    $panel->resources([BirthdayResource::class])
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
        ->register();

    require base_path('vendor/filament/filament/routes/web.php');
    app('router')->getRoutes()->refreshNameLookups();
});

test('guests must sign in to see birthdays', function () {
    foreach (['birthdays', 'birthday-calendar', 'dashboard', 'this-month', 'todays-birthdays'] as $page) {
        $this->get('/admin/'.$page)->assertRedirect('/admin/login');
    }
});

test('today lists only Manila birthdays and observes leap days', function () {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    $this->travelTo(now('Asia/Manila')->setDate(2027, 2, 28)->setTime(0, 1));
    $this->get('/admin/dashboard')->assertOk()
        ->assertSeeTextInOrder(['Dashboard', "Today's Birthdays", 'Birthdays', 'Birthday Calendar'])
        ->assertDontSeeText('This Month')
        ->assertSee(ThisMonth::getUrl());
    $this->get('/admin/todays-birthdays')->assertOk()->assertSee('No birthdays today');

    foreach (['Mira' => '2000-02-28', 'Luna' => '2004-02-29', 'Nora' => '2029-02-28', 'Jules' => '2000-03-01'] as $name => $date) {
        Birthday::factory()->create(['name' => $name, 'birth_date' => $date]);
    }

    $this->get('/admin/todays-birthdays')->assertOk()->assertSee('Mira')->assertSee('Luna')
        ->assertDontSee('Nora')->assertDontSee('Jules');
    $this->travelTo(now('Asia/Manila')->setDate(2028, 2, 28));
    $this->get('/admin/todays-birthdays')->assertOk()->assertSee('Mira')->assertDontSee('Luna');
    $this->travelTo(now('Asia/Manila')->setDate(2028, 2, 29));
    $this->get('/admin/todays-birthdays')->assertOk()->assertSee('Luna')->assertDontSee('Mira');
});

test('dashboard reminders follow Manila dates across the new year', function () {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    $this->travelTo(now('Asia/Manila')->setDate(2026, 12, 31)->setTime(1, 0));
    $this->get('/')->assertRedirect('/admin/dashboard');
    $this->get('/admin/this-month')->assertOk()->assertSee('No birthdays this month');

    foreach (['Past' => '1999-12-30', 'New Year' => '1992-01-01', 'Eve' => '2000-12-31',
        'Last day' => '1980-01-07', 'Later' => '2001-01-08', 'Future' => '2028-12-31'] as $name => $date) {
        Birthday::factory()->create(['name' => $name, 'birth_date' => $date]);
    }

    $dashboard = Livewire::test(Dashboard::class)
        ->assertSeeInOrder(['Eve', 'Today', 'New Year', 'Tomorrow', 'Last day', 'In 7 days', 'Later', 'In 8 days', 'Past', 'December 30, 2027', 'Future', 'December 31, 2028']);
    expect(preg_replace('/\s+/', ' ', strip_tags($dashboard->html())))
        ->toContain('Today 1', 'Next 7 days 2', 'This month 2');

    Livewire::test(ThisMonth::class)->assertSee('Past')->assertSee('Eve')->assertDontSee('New Year')->assertDontSee('Future');
});

test('a signed-in user can add, view, edit and delete a birthday', function () {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Livewire::test(CreateBirthday::class)
        ->assertSeeText('Create')
        ->assertFormFieldDoesNotExist('notes')
        ->assertDontSee('Create & create another')
        ->fillForm(['name' => 'Maya', 'birth_date' => '2000-03-12'])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect('/admin/birthdays');

    $birthday = Birthday::sole();
    expect($birthday->birth_date)->toBe('2000-03-12');
    $this->followingRedirects()->get('/')->assertOk()->assertSee('Maya');

    $birthday->update(['notes' => 'Send flowers']);
    Livewire::test(EditBirthday::class, ['record' => $birthday->id])
        ->assertFormFieldDoesNotExist('notes')
        ->assertActionDoesNotExist('delete')
        ->fillForm(['name' => 'Maya Cruz'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($birthday->refresh()->notes)->toBe('Send flowers');
    $this->get("/admin/birthdays/{$birthday->id}")->assertOk()->assertSee('Maya Cruz')->assertDontSee('Send flowers');

    $list = Livewire::test(ListBirthdays::class);
    $list->assertDontSee('type="checkbox"', false);
    $list->assertTableActionDoesNotExist('view');
    foreach (['edit', 'delete'] as $name) {
        $list->assertTableActionExists($name, fn (Action $action): bool => $action->isIconButton(), $birthday);
    }

    $list->mountTableAction('delete', $birthday);
    $this->assertModelExists($birthday);
    $list->callMountedTableAction();
    $this->assertModelMissing($birthday);
});

test('leap birthdays recur on February 28 in a common year and February 29 in a leap year', function () {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    $this->travelTo(now('Asia/Manila')->setDate(2027, 2, 28)->setTime(1, 0));
    $birthday = Birthday::factory()->create(['name' => 'Luna', 'birth_date' => '2004-02-29']);
    Livewire::test(ListBirthdays::class)->assertTableColumnStateSet('reminder', 'Today', $birthday);
    $this->get('/admin/birthday-calendar?month=2027-02')->assertOk()->assertSeeInOrder(['2027-02-28', 'Luna']);
    $this->travelTo(now('Asia/Manila')->setDate(2027, 3, 1));
    Livewire::test(ListBirthdays::class)->assertTableColumnStateSet('next_birthday', 'February 29, 2028', $birthday);
});

test('a birthday requires a name and date and accepts future dates', function () {
    $this->actingAs(User::factory()->create());
    $this->travelTo(now('Asia/Manila')->setDate(2026, 12, 19)->setTime(1, 0));
    Livewire::test(CreateBirthday::class)
        ->fillForm(['name' => '', 'birth_date' => null])
        ->call('create')->assertHasFormErrors(['name', 'birth_date'])
        ->fillForm(['name' => 'Alex', 'birth_date' => '2026-12-20'])
        ->call('create')->assertHasNoFormErrors();
    $birthday = Birthday::sole();
    expect($birthday->birth_date)->toBe('2026-12-20')
        ->and($birthday->reminder())->toBe('Tomorrow');
});

test('the calendar groups birthdays by day and follows date changes', function () {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    $birthday = Birthday::factory()->create(['name' => 'Ana', 'birth_date' => '1992-02-29']);
    Birthday::factory()->create(['name' => 'Bea', 'birth_date' => '2000-02-29']);
    Birthday::factory()->create(['name' => 'Cora', 'birth_date' => '2001-03-01']);

    $this->get('/admin/birthday-calendar?month=2028-02')
        ->assertOk()->assertSee('February 2028')
        ->assertSeeInOrder(['2028-02-29', 'Ana', 'Bea', '2028-03-01'])
        ->assertSee("/admin/birthdays/{$birthday->id}")->assertDontSee('Cora');

    Livewire::test(EditBirthday::class, ['record' => $birthday->id])
        ->fillForm(['birth_date' => '1992-03-02'])
        ->call('save')->assertHasNoFormErrors();

    $this->get('/admin/birthday-calendar?month=2028-03')
        ->assertOk()->assertSeeInOrder(['Cora', 'Ana'])->assertDontSee('Bea');
});
