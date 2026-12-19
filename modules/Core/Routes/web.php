<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Core routes
|--------------------------------------------------------------------------
|
| Loaded by CoreServiceProvider with middleware web, auth, verified and
| no prefix. Previously this route lived in routes/web.php as a Route::view.
|
*/

Route::get('dashboard', DashboardController::class)->name('dashboard');
