<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

/**
 * Concept: a custom Artisan generator command built from stubs.
 *
 * `php artisan make:module Blog` creates modules/Blog with the standard module
 * skeleton and adds a 'blog' entry to config/modules.php. Laravel's own
 * make:* commands work the same way: read a .stub file, replace placeholders,
 * write the result. Ours are in stubs/module/ (Laravel's convention for stubs
 * is the stubs/ folder, which is also where `php artisan stub:publish` puts its own).
 *
 * Placeholders: {{ name }} (StudlyCase), {{ slug }} (kebab-case),
 * {{ title }} (Headline Case), {{ description }}.
 */
#[Signature('make:module
    {name : The module name in StudlyCase, e.g. Blog or HelloModule}
    {--description= : One-line description for the dashboard card}')]
#[Description('Create a new module in modules/ and register it in config/modules.php')]
class MakeModuleCommand extends Command
{
    /**
     * The line in config/modules.php that new entries are inserted above.
     */
    public const CONFIG_MARKER = '// [make:module] New modules are inserted above this line. Do not remove it.';

    /**
     * Stub file => target path inside the module. Folders mapped to null get a .gitkeep.
     *
     * @var array<string, string>
     */
    private const FILES = [
        'provider.stub' => 'Providers/{{ name }}ServiceProvider.php',
        'routes.stub' => 'Routes/web.php',
        'controller.stub' => 'Http/Controllers/{{ name }}Controller.php',
        'view.stub' => 'Resources/views/index.blade.php',
        'seeder.stub' => 'Database/Seeders/{{ name }}Seeder.php',
        'config.stub' => 'Config/{{ slug }}.php',
        'test.stub' => 'Tests/Feature/{{ name }}Test.php',
        'readme.stub' => 'README.md',
    ];

    /**
     * Empty folders of the skeleton; each gets a .gitkeep so git keeps it.
     *
     * @var list<string>
     */
    private const EMPTY_FOLDERS = [
        'Http/Requests',
        'Livewire',
        'Models',
        'Database/Migrations',
        'Database/Factories',
        'Resources/lang',
    ];

    /**
     * Execute the console command.
     */
    public function handle(Filesystem $files): int
    {
        $name = (string) $this->argument('name');

        if (! preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)) {
            $this->error("Module name [{$name}] must be StudlyCase, e.g. Blog or HelloModule.");

            return self::FAILURE;
        }

        $modulePath = base_path("modules/{$name}");
        $configPath = config_path('modules.php');
        $configContents = $files->get($configPath);

        // 📘 CONCEPT: Guard clauses in generators — never overwrite work. A generator that
        // silently replaces an existing module would destroy code that is not yet committed.
        if ($files->exists($modulePath)) {
            $this->error("Module [{$name}] already exists at modules/{$name}.");

            return self::FAILURE;
        }

        if (! str_contains($configContents, self::CONFIG_MARKER)) {
            $this->error('The [make:module] marker comment is missing from config/modules.php.');

            return self::FAILURE;
        }

        $replacements = [
            '{{ name }}' => $name,
            '{{ slug }}' => Str::kebab($name),
            '{{ title }}' => Str::headline($name),
            '{{ description }}' => (string) ($this->option('description') ?: 'TODO: one-line description.'),
        ];

        foreach (self::FILES as $stub => $target) {
            $targetPath = $modulePath.'/'.strtr($target, $replacements);

            $files->ensureDirectoryExists(dirname($targetPath));
            $files->put($targetPath, strtr($files->get($this->stubPath($stub)), $replacements));
        }

        foreach (self::EMPTY_FOLDERS as $folder) {
            $files->ensureDirectoryExists("{$modulePath}/{$folder}");
            $files->put("{$modulePath}/{$folder}/.gitkeep", '');
        }

        // 📘 CONCEPT: Escaping before writing PHP source — the title and description end up
        // inside single-quoted strings in config/modules.php; an unescaped quote would break it.
        $configEntry = strtr($files->get($this->stubPath('config-entry.stub')), array_map(
            fn (string $value): string => addcslashes($value, "'\\"),
            $replacements,
        ));

        $files->put($configPath, str_replace(
            '        '.self::CONFIG_MARKER,
            $configEntry.'        '.self::CONFIG_MARKER,
            $configContents,
        ));

        $this->components->info("Module [{$name}] created in modules/{$name} and registered as [{$replacements['{{ slug }}']}].");
        $this->components->bulletList([
            "Live demo: /demo/{$replacements['{{ slug }}']}",
            'Edit the description and key_files in config/modules.php',
            "Run its tests: php artisan test modules/{$name}",
        ]);

        return self::SUCCESS;
    }

    private function stubPath(string $stub): string
    {
        return base_path("stubs/module/{$stub}");
    }
}
