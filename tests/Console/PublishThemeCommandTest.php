<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    File::deleteDirectory(resource_path('themes/commenter'));
});

afterEach(function () {
    File::deleteDirectory(resource_path('themes/commenter'));
});

it('publishes a specific bundled theme', function () {
    $this->artisan('commenter:publish-theme', ['theme' => 'modern'])
        ->expectsOutputToContain('Published theme [modern]')
        ->assertSuccessful();

    $destination = resource_path('themes/commenter/modern.php');

    expect(File::exists($destination))->toBeTrue();
    expect(File::get($destination))->toBe(File::get(dirname(__DIR__, 2) . '/resources/themes/modern.php'));
});

it('publishes all bundled themes with --all', function () {
    $this->artisan('commenter:publish-theme', ['--all' => true])
        ->assertSuccessful();

    foreach (['default', 'fancy', 'github', 'modern'] as $theme) {
        expect(File::exists(resource_path("themes/commenter/{$theme}.php")))->toBeTrue();
    }
});

it('prompts for a theme when no argument or --all is given', function () {
    config()->set('commenter.theme', 'modern');

    $this->artisan('commenter:publish-theme')
        ->expectsChoice(
            'Which theme would you like to publish?',
            'github',
            ['default', 'fancy', 'github', 'modern', 'all']
        )
        ->expectsOutputToContain('Published theme [github]')
        ->assertSuccessful();

    expect(File::exists(resource_path('themes/commenter/github.php')))->toBeTrue();
});

it('does not overwrite an existing theme without --force', function () {
    $destination = resource_path('themes/commenter/modern.php');
    File::ensureDirectoryExists(dirname($destination));
    File::put($destination, '<?php return ["item.frame" => "custom"];');

    $this->artisan('commenter:publish-theme', ['theme' => 'modern'])
        ->expectsOutputToContain('already exists')
        ->assertSuccessful();

    expect(File::get($destination))->toBe('<?php return ["item.frame" => "custom"];');
});

it('overwrites an existing theme with --force', function () {
    $destination = resource_path('themes/commenter/modern.php');
    File::ensureDirectoryExists(dirname($destination));
    File::put($destination, '<?php return ["item.frame" => "custom"];');

    $this->artisan('commenter:publish-theme', ['theme' => 'modern', '--force' => true])
        ->expectsOutputToContain('Published theme [modern]')
        ->assertSuccessful();

    expect(File::get($destination))->toBe(File::get(dirname(__DIR__, 2) . '/resources/themes/modern.php'));
});

it('fails for an unknown theme name', function () {
    $this->artisan('commenter:publish-theme', ['theme' => 'unknown'])
        ->expectsOutputToContain('Theme [unknown] not found.')
        ->assertFailed();
});

it('can publish themes via vendor:publish tag', function () {
    $this->artisan('vendor:publish', ['--tag' => 'commenter-themes'])
        ->assertSuccessful();

    foreach (['default', 'fancy', 'github', 'modern'] as $theme) {
        expect(File::exists(resource_path("themes/commenter/{$theme}.php")))->toBeTrue();
    }
});
