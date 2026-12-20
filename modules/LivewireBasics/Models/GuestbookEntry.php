<?php

namespace Modules\LivewireBasics\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\LivewireBasics\Database\Factories\GuestbookEntryFactory;

/**
 * A guestbook entry, written by either the classic form or the Livewire form.
 *
 * @property int $id
 * @property string $name
 * @property string $message
 * @property string $source 'classic' or 'livewire'
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('livewire_basics_entries')]
#[Fillable(['name', 'message', 'source'])]
#[UseFactory(GuestbookEntryFactory::class)]
class GuestbookEntry extends Model
{
    /** @use HasFactory<GuestbookEntryFactory> */
    use HasFactory;
}
