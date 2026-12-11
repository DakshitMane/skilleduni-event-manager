<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for the SkilledUni ERP.
| The Event Manager module exposes a resourceful controller guarded by
| authentication, with write operations further restricted to admins.
|
*/

Route::view('/', 'welcome')->name('home');

// Guest-only authentication routes.
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// Authenticated users may log out.
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Read-only calendar for every authenticated user (admin, teacher, student, parent).
Route::get('events/calendar', [EventController::class, 'calendar'])
    ->middleware('auth')
    ->name('events.calendar');

// Event management is restricted to administrators. The literal "events/create"
// route is declared before the "events/{event}" binding route further below so
// that it is not captured as a model id.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('events', [EventController::class, 'store'])->name('events.store');
    Route::get('events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
});

// Read-only event listing and detail for every authenticated user.
Route::middleware('auth')->group(function () {
    Route::get('events', [EventController::class, 'index'])->name('events.index');
    Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');
});
