<?php

use App\Filament\Resources\DramaNotes\Pages\ManageDramaNotes;
use App\Filament\Resources\Dramas\Pages\ManageDramas;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Resources\WatchSessions\Pages\ManageWatchSessions;
use App\Models\Drama;
use App\Models\DramaNote;
use App\Models\User;
use App\Models\WatchSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local']);
    $this->actingAs($this->viewer = User::factory()->create());
    $this->drama = Drama::factory()->for($this->viewer)->create();
});

test('each panel resource loads with at least five visible columns', function (string $path, string $page) {
    $this->get('/admin/'.$path)->assertOk();
    expect(count(Livewire::test($page)->instance()->getTable()->getVisibleColumns()))->toBeGreaterThanOrEqual(5);
})->with([
    ['dramas', ManageDramas::class],
    ['users', ManageUsers::class],
    ['watch-sessions', ManageWatchSessions::class],
    ['drama-notes', ManageDramaNotes::class],
]);

test('users can only see their own account and update their display name', function () {
    $other = User::factory()->create();
    Livewire::test(ManageUsers::class)
        ->assertCanSeeTableRecords([$this->viewer])
        ->assertCanNotSeeTableRecords([$other])
        ->assertTableColumnStateSet('dramas_count', 1, $this->viewer)
        ->callTableAction('edit', $this->viewer, data: ['name' => 'Mira'])
        ->assertHasNoTableActionErrors();

    expect($this->viewer->refresh()->name)->toBe('Mira');
});

test('viewers can log sessions and notes only for their own dramas', function (string $page, string $model, array $data) {
    $other = $model::factory()->create();
    $list = Livewire::test($page)->assertCanNotSeeTableRecords([$other]);
    $list->callAction('create', data: ['drama_id' => $other->drama_id] + $data)
        ->assertHasActionErrors(['drama_id'])->unmountAction();
    $list->callAction('create', data: ['drama_id' => $this->drama->id] + $data)
        ->assertHasNoActionErrors()
        ->assertSeeText($this->drama->title)
        ->assertDontSeeText('Secret ending');

    $this->assertDatabaseHas($model, ['drama_id' => $this->drama->id] + $data);
    $this->assertDatabaseCount($model, 2);
})->with([
    [ManageWatchSessions::class, WatchSession::class, ['watched_on' => '2025-01-15', 'minutes' => 42, 'platform' => 'YouTube']],
    [ManageDramaNotes::class, DramaNote::class, ['title' => 'Finale', 'body' => 'Secret ending', 'is_spoiler' => true]],
]);
