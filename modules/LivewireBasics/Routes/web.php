<?php

use Illuminate\Support\Facades\Route;
use Modules\LivewireBasics\Http\Controllers\GuestbookController;

/*
|--------------------------------------------------------------------------
| Livewire Basics demo routes
|--------------------------------------------------------------------------
|
| Loaded inside: prefix demo/livewire-basics · name demo.livewire-basics. ·
| middleware web, auth, verified.
|
| Only the CLASSIC form needs a POST route. Livewire components send their
| updates to Livewire's own endpoint, so they need no routes of their own.
|
*/

Route::get('/', [GuestbookController::class, 'index'])->name('index');
Route::post('entries', [GuestbookController::class, 'store'])->name('entries.store');
