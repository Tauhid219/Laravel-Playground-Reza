<?php

use Illuminate\Support\Facades\Route;
use Modules\Controllers\Http\Controllers\NoteController;
use Modules\Controllers\Http\Controllers\NoteStatsController;
use Modules\Controllers\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Controllers demo routes
|--------------------------------------------------------------------------
|
| Loaded inside: prefix demo/controllers · name demo.controllers. ·
| middleware web, auth, verified (see ControllersServiceProvider).
|
*/

// 📘 CONCEPT: Route::controller() group — several routes on one plain controller; each
// route names only the method. Saves repeating [PageController::class, '...'] on every line.
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('routes', 'routes')->name('routes');
});

// 📘 CONCEPT: Resource route — one line registers the 7 CRUD routes:
//   GET notes            index    notes.index
//   GET notes/create     create   notes.create
//   POST notes           store    notes.store
//   GET notes/{note}     show     notes.show
//   GET notes/{note}/edit edit    notes.edit
//   PUT/PATCH notes/{note} update notes.update
//   DELETE notes/{note}  destroy  notes.destroy
// Partial resources: ->only(['index', 'show']) or ->except(['destroy']).
// For JSON APIs use Route::apiResource(), which leaves out create and edit (they return forms).
Route::resource('notes', NoteController::class);

// 📘 CONCEPT: Invokable (single action) controller — pass the class, no method name.
// Laravel calls __invoke(). Good for an action that doesn't fit the 7 resource verbs.
Route::get('notes-stats', NoteStatsController::class)->name('notes.stats');
