<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// The /dashboard route moved to modules/Core/Routes/web.php.
// Feature demos are registered by their modules under /demo/{slug} (see config/modules.php).

require __DIR__.'/settings.php';
