<?php

use Illuminate\Support\Facades\Route;
use Modules\Validation\Http\Controllers\EventRegistrationController;

/*
|--------------------------------------------------------------------------
| Validation demo routes
|--------------------------------------------------------------------------
|
| Loaded inside: prefix demo/validation · name demo.validation. · middleware web, auth, verified.
|
*/

Route::get('/', [EventRegistrationController::class, 'create'])->name('index');
Route::post('/', [EventRegistrationController::class, 'store'])->name('store');
