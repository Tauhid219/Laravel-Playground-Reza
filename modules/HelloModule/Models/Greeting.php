<?php

namespace Modules\HelloModule\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\HelloModule\Database\Factories\GreetingFactory;

/**
 * Concept: an Eloquent model inside a module, with its factory in the module too.
 *
 * Why Laravel can't find the factory by itself: HasFactory guesses the factory
 * class from the model's namespace. For App\Models\Post it guesses
 * Database\Factories\PostFactory. For Modules\HelloModule\Models\Greeting it
 * would guess Database\Factories\Modules\HelloModule\Models\GreetingFactory,
 * which doesn't exist. So we name the factory explicitly.
 *
 * Two ways to do that:
 *   1. #[UseFactory(GreetingFactory::class)]   (Laravel 12+, used here)
 *   2. protected static function newFactory(): GreetingFactory
 *      { return GreetingFactory::new(); }       (works on every version)
 *
 * @property int $id
 * @property string $message
 * @property string $author
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('hello_greetings')]
#[Fillable(['message', 'author'])]
#[UseFactory(GreetingFactory::class)]
class Greeting extends Model
{
    /** @use HasFactory<GreetingFactory> */
    use HasFactory;
}
