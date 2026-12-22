<?php

namespace App\Providers\Filament;

use App\Filament\Resources\DramaNotes\DramaNoteResource;
use App\Filament\Resources\Dramas\DramaResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\WatchSessions\WatchSessionResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->favicon('favicon.ico')
            ->profile()
            ->registration()
            ->spa()
            ->brandName('DramaReel')
            ->topNavigation()
            ->breadcrumbs(false)
            ->maxContentWidth('full')
            ->colors([
                'primary' => Color::Pink,
                'success' => Color::Pink,
            ])
            ->resources([
                DramaResource::class,
                WatchSessionResource::class,
                DramaNoteResource::class,
                UserResource::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
