<?php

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

        // [make:module] New modules are inserted above this line. Do not remove it.

    ],

];
