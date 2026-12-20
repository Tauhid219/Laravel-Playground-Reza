<?php

namespace Modules\Controllers\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\Controllers\Database\Factories\NoteFactory;

/**
 * Concept: the model behind the resource controller demo.
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('controllers_notes')]
#[Fillable(['title', 'body'])]
#[UseFactory(NoteFactory::class)]
class Note extends Model
{
    /** @use HasFactory<NoteFactory> */
    use HasFactory;
}
