<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\MeetingController;


Route::inertia('/', 'Welcome')->name('home');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');

Route::get('/meeting/create', [MeetingController::class, 'create'])->name('meeting.create');
Route::get('/meeting/{room}', [MeetingController::class, 'show'])->name('meeting.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
