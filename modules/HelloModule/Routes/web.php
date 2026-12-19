<?php

use Illuminate\Support\Facades\Route;
use Modules\HelloModule\Http\Controllers\HelloModuleController;

/*
|--------------------------------------------------------------------------
| Hello Module routes
|--------------------------------------------------------------------------
|
| HelloModuleServiceProvider loads this file inside a group with:
|   prefix     demo/hello-module
|   name       demo.hello-module.
|   middleware web, auth, verified
|
| So '/' below is /demo/hello-module and 'index' is route('demo.hello-module.index').
| The dashboard's "Live demo" button links to demo.hello-module.index.
|
*/

Route::get('/', HelloModuleController::class)->name('index');
