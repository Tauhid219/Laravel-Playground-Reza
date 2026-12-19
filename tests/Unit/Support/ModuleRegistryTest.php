<?php

use App\Support\ModuleRegistry;

function registryWith(array $modules): ModuleRegistry
{
    return new ModuleRegistry($modules);
}

function moduleDefinition(array $overrides = []): array
{
    return array_merge([
        'name' => 'Example',
        'title' => 'Example',
        'description' => 'An example module.',
        'enabled' => true,
        'provider' => 'Modules\\Example\\Providers\\ExampleServiceProvider',
    ], $overrides);
}

it('leaves disabled modules out of the enabled list', function () {
    $registry = registryWith([
        'on' => moduleDefinition(),
        'off' => moduleDefinition(['enabled' => false]),
    ]);

    expect($registry->enabled()->keys()->all())->toBe(['on'])
        ->and($registry->isEnabled('off'))->toBeFalse();
});

it('keeps required modules enabled even when their flag is false', function () {
    $registry = registryWith([
        'core' => moduleDefinition(['enabled' => false, 'required' => true]),
    ]);

    expect($registry->isEnabled('core'))->toBeTrue();
});

it('does not list required modules as demos', function () {
    $registry = registryWith([
        'core' => moduleDefinition(['required' => true]),
        'demo' => moduleDefinition(),
    ]);

    expect($registry->demos()->keys()->all())->toBe(['demo']);
});

it('returns null for a module without a seeder class', function () {
    $registry = registryWith(['example' => moduleDefinition(['name' => 'DoesNotExist'])]);

    expect($registry->seederFor('example'))->toBeNull()
        ->and($registry->seederFor('unknown-slug'))->toBeNull();
});
