<?php

use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/eventos/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'participant'])->group(function () {
    Route::get('/minhas-inscricoes', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/eventos/{event}/inscrever', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::delete('/eventos/{event}/inscricao', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::middleware(['auth', 'organizer'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('eventos', AdminEventController::class)
        ->parameters(['eventos' => 'event'])
        ->except(['show']);
});
