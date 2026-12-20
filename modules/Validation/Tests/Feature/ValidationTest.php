<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Modules\Validation\Rules\BangladeshiMobileNumber;

beforeEach(function () {
    $this->skipIfModuleDisabled('validation');
    $this->actingAs(User::factory()->create());
});

/**
 * A registration that passes every rule. Tests override single fields.
 *
 * @return array<string, mixed>
 */
function validRegistration(array $overrides = []): array
{
    return array_merge([
        'name' => 'Reza',
        'email' => 'reza.attendee@example.com',
        'phone' => '01712345678',
        'age' => 30,
        'ticket_type' => 'standard',
        'student_id' => null,
        'event_date' => now()->addMonth()->toDateString(),
        'topics' => ['livewire', 'queues'],
        'coupon' => null,
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'terms' => '1',
    ], $overrides);
}

function postRegistration(array $overrides = []): TestResponse
{
    return test()->from(route('demo.validation.index'))
        ->post(route('demo.validation.store'), validRegistration($overrides));
}

it('redirects guests to the login page', function () {
    auth()->logout();

    $this->get(route('demo.validation.index'))->assertRedirect(route('login'));
});

it('renders the registration form', function () {
    $this->get(route('demo.validation.index'))->assertOk()->assertSee('Ticket type');
});

it('accepts a valid registration and flashes the validated data without the password', function () {
    postRegistration()
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('demo.validation.index'))
        ->assertSessionHas('validated', fn (array $validated): bool => $validated['name'] === 'Reza'
            && ! array_key_exists('password', $validated));
});

it('normalizes phone and email before validating', function () {
    postRegistration(['phone' => '017-1234 5678', 'email' => '  Reza.Attendee@Example.COM '])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('validated', fn (array $validated): bool => $validated['phone'] === '01712345678'
            && $validated['email'] === 'reza.attendee@example.com');
});

it('rejects invalid input on the right field', function (array $overrides, string $field) {
    postRegistration($overrides)
        ->assertRedirect(route('demo.validation.index'))
        ->assertSessionHasErrors($field);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'malformed email' => [['email' => 'not-an-email'], 'email'],
    'age below range' => [['age' => 10], 'age'],
    'unknown ticket type' => [['ticket_type' => 'backstage'], 'ticket_type'],
    'event date in the past' => [['event_date' => now()->subDay()->toDateString()], 'event_date'],
    'too many topics' => [['topics' => ['livewire', 'eloquent', 'queues', 'testing']], 'topics'],
    'duplicate topic' => [['topics' => ['livewire', 'livewire']], 'topics.0'],
    'wrong coupon' => [['coupon' => 'FREE'], 'coupon'],
    'unconfirmed password' => [['password_confirmation' => 'different1'], 'password'],
    'password without numbers' => [['password' => 'onlyletters', 'password_confirmation' => 'onlyletters'], 'password'],
    'terms not accepted' => [['terms' => null], 'terms'],
]);

it('rejects an email that already belongs to a user', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    postRegistration(['email' => 'taken@example.com'])->assertSessionHasErrors('email');
});

it('requires a student id only for student tickets', function () {
    postRegistration(['ticket_type' => 'student'])
        ->assertSessionHasErrors(['student_id' => 'Please enter your student ID for a student ticket.']);

    postRegistration(['ticket_type' => 'student', 'student_id' => 'DU-2024-001'])->assertSessionHasNoErrors();
});

it('rejects VIP tickets for guests under 21 in the after hook', function () {
    postRegistration(['ticket_type' => 'vip', 'age' => 19])
        ->assertSessionHasErrors(['ticket_type' => 'VIP tickets are only for guests aged 21 or over.']);

    postRegistration(['ticket_type' => 'vip', 'age' => 25])->assertSessionHasNoErrors();
});

it('uses the custom attribute name in the custom rule message', function () {
    postRegistration(['phone' => '12345'])
        ->assertSessionHasErrors(['phone' => 'The mobile number must be a Bangladeshi mobile number, like 01712345678.']);
});

it('shows the error summary and keeps old input after a failed submit', function () {
    $this->followingRedirects()
        ->from(route('demo.validation.index'))
        ->post(route('demo.validation.store'), validRegistration(['name' => 'Kept name', 'terms' => null]))
        ->assertOk()
        ->assertSee('There is 1 problem with your input.')
        ->assertSee('You must accept the terms to register.')
        ->assertSee('value="Kept name"', escape: false);
});

it('accepts Bangladeshi mobile numbers and rejects others', function (string $number, bool $passes) {
    $validator = validator(['phone' => $number], ['phone' => [new BangladeshiMobileNumber]]);

    expect($validator->passes())->toBe($passes);
})->with([
    ['01712345678', true],
    ['+8801712345678', true],
    ['8801912345678', true],
    ['01212345678', false],
    ['0171234567', false],
    ['abc', false],
]);

it('removes its routes when the module is disabled', function () {
    $this->rebootWithModulesDisabled('validation');

    expect(Route::has('demo.validation.index'))->toBeFalse();
});
