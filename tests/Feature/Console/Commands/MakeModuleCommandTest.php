<?php

use Illuminate\Support\Facades\File;

/*
 * make:module writes into the real modules/ folder and config/modules.php,
 * so every test restores both afterwards. The module name is unlikely to
 * clash with a real module.
 */

beforeEach(function () {
    $this->moduleName = 'ZzGeneratorProbe';
    $this->modulePath = base_path('modules/ZzGeneratorProbe');
    $this->originalConfig = File::get(config_path('modules.php'));
});

afterEach(function () {
    File::deleteDirectory($this->modulePath);
    File::put(config_path('modules.php'), $this->originalConfig);
});

it('generates the module skeleton from the stubs', function () {
    $this->artisan('make:module', ['name' => $this->moduleName])->assertSuccessful();

    expect($this->modulePath.'/Providers/ZzGeneratorProbeServiceProvider.php')->toBeFile()
        ->and($this->modulePath.'/Routes/web.php')->toBeFile()
        ->and($this->modulePath.'/Http/Controllers/ZzGeneratorProbeController.php')->toBeFile()
        ->and($this->modulePath.'/Resources/views/index.blade.php')->toBeFile()
        ->and($this->modulePath.'/Database/Seeders/ZzGeneratorProbeSeeder.php')->toBeFile()
        ->and($this->modulePath.'/Config/zz-generator-probe.php')->toBeFile()
        ->and($this->modulePath.'/Tests/Feature/ZzGeneratorProbeTest.php')->toBeFile()
        ->and($this->modulePath.'/README.md')->toBeFile()
        ->and($this->modulePath.'/Database/Migrations/.gitkeep')->toBeFile();

    expect(File::get($this->modulePath.'/Providers/ZzGeneratorProbeServiceProvider.php'))
        ->toContain('namespace Modules\ZzGeneratorProbe\Providers;')
        ->toContain("public const SLUG = 'zz-generator-probe';")
        ->not->toContain('{{');
});

it('registers the new module in config/modules.php above the marker', function () {
    $this->artisan('make:module', [
        'name' => $this->moduleName,
        '--description' => "It's a probe",
    ])->assertSuccessful();

    $config = File::get(config_path('modules.php'));
    $modules = require config_path('modules.php');

    expect($modules['modules']['zz-generator-probe'])->toMatchArray([
        'name' => 'ZzGeneratorProbe',
        'title' => 'Zz Generator Probe',
        'description' => "It's a probe",
        'enabled' => true,
    ])->and(strpos($config, "'zz-generator-probe'"))->toBeLessThan(strpos($config, '[make:module]'));
});

it('refuses to overwrite an existing module', function () {
    File::ensureDirectoryExists($this->modulePath);

    $this->artisan('make:module', ['name' => $this->moduleName])
        ->expectsOutputToContain('already exists')
        ->assertFailed();

    expect(File::get(config_path('modules.php')))->toBe($this->originalConfig);
});

it('rejects a name that is not StudlyCase', function (string $name) {
    $this->artisan('make:module', ['name' => $name])->assertFailed();

    expect(base_path("modules/{$name}"))->not->toBeDirectory();
})->with(['blog', 'hello-module', '1Blog']);
