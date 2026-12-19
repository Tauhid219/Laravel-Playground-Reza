<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Concept: a read-only view over config/modules.php.
 *
 * Everything that needs to know "which modules exist and which are on"
 * (the central provider, the dashboard, the sidebar, the database seeder)
 * asks this class instead of reading the config array itself. That keeps the
 * rules ("required modules are always on", "how is a seeder class named")
 * in one place.
 *
 * It is bound as a singleton in App\Providers\ModuleServiceProvider, so
 * resolve it with app(ModuleRegistry::class) or constructor injection.
 *
 * @phpstan-type ModuleDefinition array{
 *     name: string,
 *     title: string,
 *     description: string,
 *     icon?: string,
 *     enabled?: bool,
 *     required?: bool,
 *     provider?: string,
 *     key_files?: list<string>,
 * }
 */
class ModuleRegistry
{
    /**
     * @param  array<string, ModuleDefinition>  $modules  Keyed by slug.
     */
    public function __construct(private readonly array $modules) {}

    /**
     * Every module listed in the config, enabled or not.
     *
     * @return Collection<string, ModuleDefinition>
     */
    public function all(): Collection
    {
        return collect($this->modules);
    }

    /**
     * Modules whose provider should be registered.
     *
     * @return Collection<string, ModuleDefinition>
     */
    public function enabled(): Collection
    {
        // 📘 CONCEPT: Required modules — Core owns /dashboard, the page Fortify sends
        // users to after login. Switching it off would break login, so the flag is ignored.
        return $this->all()->filter(
            fn (array $module): bool => ($module['required'] ?? false) || ($module['enabled'] ?? false)
        );
    }

    /**
     * Enabled feature demos: what the dashboard cards and sidebar menu show.
     * Required infrastructure modules (Core) are not demos, so they are left out.
     *
     * @return Collection<string, ModuleDefinition>
     */
    public function demos(): Collection
    {
        return $this->enabled()->reject(fn (array $module): bool => $module['required'] ?? false);
    }

    public function isEnabled(string $slug): bool
    {
        return $this->enabled()->has($slug);
    }

    /**
     * The conventional seeder class of a module: Modules\{Name}\Database\Seeders\{Name}Seeder.
     *
     * @return class-string|null Null when the module has no seeder.
     */
    public function seederFor(string $slug): ?string
    {
        $name = $this->modules[$slug]['name'] ?? null;

        if ($name === null) {
            return null;
        }

        $seeder = "Modules\\{$name}\\Database\\Seeders\\{$name}Seeder";

        return class_exists($seeder) ? $seeder : null;
    }
}
