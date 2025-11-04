<?php

use App\Livewire\TournamentDivisions;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightClassListController;
use App\Http\Controllers\TournamentDivisionController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/tkd-registration', function () {
    return view('tkd.registration');
})->middleware('auth');

Route::get('/weight-class-list', [WeightClassListController::class, 'index'])
    // ->middleware('auth')
    ->name('weight-class.index');

Route::get('/divisions', [TournamentDivisionController::class, 'divisions'])
    ->name('tournament.divisions');

Route::get('/tournament/divisions', TournamentDivisions::class)
    ->name('tournament.divisions');

require __DIR__ . '/auth.php';
