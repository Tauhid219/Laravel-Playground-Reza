<?php

namespace Modules\Controllers\Http\Requests;

/**
 * Validation for NoteController::update(). Same rules as store today; a
 * separate class keeps the two free to diverge (e.g. fields that can't change).
 */
class UpdateNoteRequest extends StoreNoteRequest {}
