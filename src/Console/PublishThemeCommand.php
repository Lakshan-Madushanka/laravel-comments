<?php

namespace LakM\Commenter\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class PublishThemeCommand extends Command
{
    protected $signature = 'commenter:publish-theme
        {theme? : The name of the theme to publish}
        {--all : Publish all bundled themes}
        {--force : Overwrite any existing theme files}';

    protected $description = 'Publish Commenter theme definition files to your application';

    public function handle(Filesystem $filesystem): int
    {
        $sourceDirectory = dirname(__DIR__, 2) . '/resources/themes';
        $availableThemes = $this->getAvailableThemes($filesystem, $sourceDirectory);

        if ($availableThemes === []) {
            $this->error('No bundled Commenter themes were found.');

            return self::FAILURE;
        }

        $themesToPublish = $this->resolveThemesToPublish($availableThemes);

        if ($themesToPublish === null) {
            return self::FAILURE;
        }

        $destinationDirectory = resource_path('themes/commenter');
        $filesystem->ensureDirectoryExists($destinationDirectory);

        $force = (bool) $this->option('force');
        $published = 0;

        foreach ($themesToPublish as $theme) {
            $source = "{$sourceDirectory}/{$theme}.php";
            $destination = "{$destinationDirectory}/{$theme}.php";

            if ($filesystem->exists($destination) && !$force) {
                $this->warn("Theme [{$theme}] already exists at [{$destination}]. Use --force to overwrite.");

                continue;
            }

            $filesystem->copy($source, $destination);
            $this->info("Published theme [{$theme}] to [{$destination}].");
            $published++;
        }

        if ($published > 0) {
            $this->newLine();
            $this->line('Remember to keep all theme keys intact when editing a published theme file.');
        }

        return self::SUCCESS;
    }

    /**
     * @return list<string>
     */
    protected function getAvailableThemes(Filesystem $filesystem, string $sourceDirectory): array
    {
        if (!$filesystem->isDirectory($sourceDirectory)) {
            return [];
        }

        $themes = [];

        foreach ($filesystem->files($sourceDirectory) as $file) {
            if ($file->getExtension() === 'php') {
                $themes[] = $file->getFilenameWithoutExtension();
            }
        }

        sort($themes);

        return $themes;
    }

    /**
     * @param  list<string>  $availableThemes
     * @return list<string>|null
     */
    protected function resolveThemesToPublish(array $availableThemes): ?array
    {
        if ($this->option('all')) {
            return $availableThemes;
        }

        $theme = $this->argument('theme');

        if (is_string($theme) && trim($theme) !== '') {
            $normalized = strtolower(trim($theme));

            if (!in_array($normalized, $availableThemes, true)) {
                $this->error("Theme [{$theme}] not found. Available themes: " . implode(', ', $availableThemes) . '.');

                return null;
            }

            return [$normalized];
        }

        $configuredTheme = strtolower(trim((string) config('commenter.theme', 'default')));
        $default = in_array($configuredTheme, $availableThemes, true) ? $configuredTheme : $availableThemes[0];

        $choice = $this->choice(
            'Which theme would you like to publish?',
            array_merge($availableThemes, ['all']),
            $default
        );

        return $choice === 'all' ? $availableThemes : [$choice];
    }
}
