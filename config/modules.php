<?php

use Modules\Blade\Providers\BladeServiceProvider;
use Modules\Controllers\Providers\ControllersServiceProvider;
use Modules\Core\Providers\CoreServiceProvider;
use Modules\HelloModule\Providers\HelloModuleServiceProvider;
use Modules\LivewireBasics\Providers\LivewireBasicsServiceProvider;
use Modules\Routing\Providers\RoutingServiceProvider;
use Modules\Validation\Providers\ValidationServiceProvider;

/*
|--------------------------------------------------------------------------
| Module registry: the single source of truth
|--------------------------------------------------------------------------
|
| Concept: a hand-built module system. Every feature of this playground lives
| in modules/{Name} and is listed here exactly once. This one array drives:
|
|   - provider registration  (App\Providers\ModuleServiceProvider)
|   - the feature dashboard  (modules/Core)
|   - the sidebar menu       (resources/views/layouts/app/sidebar.blade.php)
|   - database seeding       (Database\Seeders\DatabaseSeeder)
|
| Every entry is keyed by the module's slug (kebab-case). The slug is used for
| the URL prefix (/demo/{slug}), the route name prefix (demo.{slug}.) and the
| view namespace ({slug}::index).
|
| Entry keys:
|   name        StudlyCase folder / namespace name: modules/{name}, Modules\{name}
|   title       Card and menu title
|   description One line shown on the dashboard card
|   icon        Heroicon name for the sidebar (https://heroicons.com)
|   enabled     false = no provider, so no routes, views, migrations, menu entry
|   required    true = always on (Core). The enabled flag is ignored.
|   provider    The module's own service provider class
|   key_files   Paths listed on the dashboard card, relative to the project root
|
*/

return [

    'modules' => [

        'core' => [
            'name' => 'Core',
            'title' => 'Core',
            'description' => 'Feature dashboard: one card per enabled module, built from config/modules.php.',
            'icon' => 'home',
            'enabled' => true,
            // Core owns /dashboard (Fortify's post-login page), so it can't be switched off.
            'required' => true,
            'provider' => CoreServiceProvider::class,
            'key_files' => [
                'modules/Core/Providers/CoreServiceProvider.php',
                'modules/Core/Http/Controllers/DashboardController.php',
                'modules/Core/Resources/views/dashboard.blade.php',
                'app/Providers/ModuleServiceProvider.php',
                'app/Support/ModuleRegistry.php',
            ],
        ],

        'hello-module' => [
            'name' => 'HelloModule',
            'title' => 'Hello Module',
            'description' => 'The smallest possible module: proves that route, view, migration, factory, seeder, Livewire, tests and enable/disable all work.',
            'icon' => 'hand-raised',
            'enabled' => true,
            'provider' => HelloModuleServiceProvider::class,
            'key_files' => [
                'modules/HelloModule/Providers/HelloModuleServiceProvider.php',
                'modules/HelloModule/Models/Greeting.php',
                'modules/HelloModule/Database/Factories/GreetingFactory.php',
                'modules/HelloModule/Livewire/WaveCounter.php',
                'modules/HelloModule/Tests/Feature/HelloModuleTest.php',
            ],
        ],

        'routing' => [
            'name' => 'Routing',
            'title' => 'Routing',
            'description' => 'Named routes, groups, parameters and constraints, route model binding (implicit, custom key, explicit), redirects and a scoped fallback.',
            'icon' => 'map',
            'enabled' => true,
            'provider' => RoutingServiceProvider::class,
            'key_files' => [
                'modules/Routing/Routes/web.php',
                'modules/Routing/Providers/RoutingServiceProvider.php',
                'modules/Routing/Http/Controllers/RouteDemoController.php',
                'modules/Routing/Models/Article.php',
            ],
        ],

        'controllers' => [
            'name' => 'Controllers',
            'title' => 'Controllers',
            'description' => 'Resource, invokable (single action) and plain controllers grouped with Route::controller(), with dependency injection and controller middleware.',
            'icon' => 'arrows-right-left',
            'enabled' => true,
            'provider' => ControllersServiceProvider::class,
            'key_files' => [
                'modules/Controllers/Routes/web.php',
                'modules/Controllers/Http/Controllers/NoteController.php',
                'modules/Controllers/Http/Controllers/NoteStatsController.php',
                'modules/Controllers/Http/Controllers/PageController.php',
                'modules/Controllers/Http/Requests/StoreNoteRequest.php',
            ],
        ],

        'blade' => [
            'name' => 'Blade',
            'title' => 'Blade',
            'description' => 'Classic @extends layouts vs component layouts, class and anonymous components, slots, attributes and the most useful directives.',
            'icon' => 'code-bracket',
            'enabled' => true,
            'provider' => BladeServiceProvider::class,
            'key_files' => [
                'modules/Blade/Providers/BladeServiceProvider.php',
                'modules/Blade/View/Components/StatCard.php',
                'modules/Blade/Resources/views/components/alert.blade.php',
                'modules/Blade/Resources/views/layouts/classic.blade.php',
                'modules/Blade/Resources/views/index.blade.php',
            ],
        ],

        'livewire-basics' => [
            'name' => 'LivewireBasics',
            'title' => 'Livewire Basics',
            'description' => 'Livewire properties, actions and validation, next to the same form built with a classic controller.',
            'icon' => 'bolt',
            'enabled' => true,
            'provider' => LivewireBasicsServiceProvider::class,
            'key_files' => [
                'modules/LivewireBasics/Livewire/Counter.php',
                'modules/LivewireBasics/Livewire/GuestbookForm.php',
                'modules/LivewireBasics/Livewire/EntryList.php',
                'modules/LivewireBasics/Http/Controllers/GuestbookController.php',
                'modules/LivewireBasics/Http/Requests/StoreGuestbookEntryRequest.php',
            ],
        ],

        'validation' => [
            'name' => 'Validation',
            'title' => 'Validation',
            'description' => 'Form Requests, built-in and conditional rules, a custom rule class, custom messages and error display.',
            'icon' => 'shield-check',
            'enabled' => true,
            'provider' => ValidationServiceProvider::class,
            'key_files' => [
                'modules/Validation/Http/Requests/RegisterForEventRequest.php',
                'modules/Validation/Rules/BangladeshiMobileNumber.php',
                'modules/Validation/Http/Controllers/EventRegistrationController.php',
                'modules/Validation/Resources/views/index.blade.php',
            ],
        ],

        // [make:module] New modules are inserted above this line. Do not remove it.

    ],

];
