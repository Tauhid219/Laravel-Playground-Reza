<?php

use Illuminate\Support\Facades\Route;
use Modules\Blade\Http\Controllers\BladeDemoController;

/*
|--------------------------------------------------------------------------
| Blade demo routes
|--------------------------------------------------------------------------
|
| Loaded inside: prefix demo/blade · name demo.blade. · middleware web, auth, verified.
|
*/

Route::controller(BladeDemoController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('classic-layout', 'classic')->name('classic');
});
