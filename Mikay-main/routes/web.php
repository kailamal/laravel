<?php

use Filament\Http\Controllers\RedirectToHomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', RedirectToHomeController::class);
