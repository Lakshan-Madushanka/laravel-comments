<?php

namespace LakM\Commenter\Console;

use Illuminate\Console\Command;
use LakM\Commenter\Console\Concerns\BuildAssets;
use Symfony\Component\Console\Helper\SymfonyQuestionHelper;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Process\Process;

class InstallCommand extends Command
{
    use BuildAssets;

    protected $signature = 'commenter:install';

    protected $description = 'This will install the package';

    private const ADMIN_PANEL_PACKAGE = 'lakm/laravel-comments-admin-panel';
    private const ADMIN_PANEL_REPO = 'https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel';
    private const COMMENTER_REPO = 'https://github.com/Lakshan-Madushanka/laravel-comments';

    public function handle(): void
    {
        $this->info("❤️  Commenter installer");
        $this->newLine();

        $this->publishConfigs();
        $built = $this->buildAssets();
        $this->publishAssets();
        $this->publishMigrations();
        $migrated = $this->runMigrations();

        $this->showStatus($migrated, $built);

        $adminPanelInstalled = $this->installAdminPanel();

        $this->suggestTrueReviewer();
        $this->askSupport($adminPanelInstalled);
    }

    private function publishConfigs(): void
    {
        $this->callSilent('vendor:publish', ['--tag' => 'commenter-config']);
    }

    private function publishAssets(): void
    {
        $this->callSilent('vendor:publish', ['--tag' => 'commenter-assets', '--force' => true]);
    }

    private function publishMigrations(): void
    {
        $this->callSilent('vendor:publish', ['--tag' => 'commenter-migrations']);
    }

    private function runMigrations(): bool
    {
        if ($confirmed = $this->confirm(
            'Do you wish to run migrations (if not you have to manually do that) ?',
            false
        )) {
            $this->callSilent('migrate');
        }

        return $confirmed;
    }

    private function showStatus(bool $migrated, bool $assetsBuild): void
    {
        $this->info("✅  Config published");
        $this->info("✅  Assets published");
        $this->info("✅  Migrations published");

        if ($migrated) {
            $this->info("✅  Ran Migrations");
            $this->newLine();
        } else {
            $this->error("❌  Ran Migrations");
            $this->newLine();
            $this->warn("Run 'php artisan migrate' command and add assets to your layout files to finish the installation");
            $this->newLine();
        }

        if ($assetsBuild) {
            $this->info("✅  Assets built");
            $this->newLine();
        } else {
            $this->error("❌  Assets built");
            $this->newLine();
        }

        if ($migrated && $assetsBuild) {
            $this->warn("All set! Simply add assets to your layout files to finish the installation");
        } else {
            $this->error("🚨  installation uncompleted!");
        }
    }

    private function installAdminPanel(): bool
    {
        if ($this->isAdminPanelInstalled()) {
            $this->info('✅  Commenter admin panel is already installed');
            $this->newLine();

            return true;
        }

        $wantsAdminPanel = $this->confirm(
            'Would you like to install the Commenter admin panel alongside?',
            false
        );

        if (! $wantsAdminPanel) {
            return false;
        }

        $this->info('Installing Commenter admin panel...');

        $process = new Process($this->composerRequireCommand(), base_path(), null, null, null);
        $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });

        if (! $process->isSuccessful()) {
            $this->error('❌  Admin panel installation failed. You can install it manually with: composer require ' . self::ADMIN_PANEL_PACKAGE . ' -W');
            $this->newLine();

            return false;
        }

        $this->info('✅  Admin panel installed');
        $this->line('You can complete its setup with: php artisan commenter-admin-panel:install');
        $this->newLine();

        return true;
    }

    private function isAdminPanelInstalled(): bool
    {
        if (class_exists(\Composer\InstalledVersions::class)) {
            return \Composer\InstalledVersions::isInstalled(self::ADMIN_PANEL_PACKAGE);
        }

        return class_exists('LakM\\CommentsAdminPanel\\CommentsAdminPanelServiceProvider');
    }

    /**
     * @return array<int, string>
     */
    private function composerRequireCommand(): array
    {
        $composerPhar = base_path('composer.phar');

        if (file_exists($composerPhar)) {
            return [PHP_BINARY, $composerPhar, 'require', self::ADMIN_PANEL_PACKAGE, '-W'];
        }

        $composer = $this->findComposerExecutable();

        return [$composer, 'require', self::ADMIN_PANEL_PACKAGE, '-W'];
    }

    private function findComposerExecutable(): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return 'composer';
        }

        $process = new Process(['which', 'composer']);
        $process->run();

        if ($process->isSuccessful()) {
            $path = trim($process->getOutput());

            if ($path !== '') {
                return $path;
            }
        }

        return 'composer';
    }

    private function askSupport(bool $adminPanelInstalled): void
    {
        $this->newLine();

        $wantsToSupport = (new SymfonyQuestionHelper())->ask(
            new ArrayInput([]),
            $this->output,
            new ConfirmationQuestion(
                ' <options=bold>❤️  Wanna encourage us by starring Commenter on GitHub?</>',
                true,
            )
        );

        if ($wantsToSupport === true) {
            $this->openLink(self::COMMENTER_REPO);
        }

        if (! $adminPanelInstalled) {
            return;
        }

        $wantsToSupportAdminPanel = (new SymfonyQuestionHelper())->ask(
            new ArrayInput([]),
            $this->output,
            new ConfirmationQuestion(
                ' <options=bold>⭐  Wanna show support by starring the Commenter admin panel on GitHub too?</>',
                true,
            )
        );

        if ($wantsToSupportAdminPanel === true) {
            $this->openLink(self::ADMIN_PANEL_REPO);
        }
    }

    private function suggestTrueReviewer(): void
    {
        $this->newLine();

        $wantsToSupport = (new SymfonyQuestionHelper())->ask(
            new ArrayInput([]),
            $this->output,
            new ConfirmationQuestion(
                ' <options=bold>🌟🌟🌟  Looking for an elegant product review system with integrated ratings? try our TrueReviewer 🌟🌟🌟</>',
                true,
            )
        );

        if ($wantsToSupport === true) {
            $this->openLink("https://truereviewer.netlify.app");
        }
    }

    private function openLink(string $link): void
    {
        if (PHP_OS_FAMILY == 'Darwin') {
            exec('open ' . $link);
        }
        if (PHP_OS_FAMILY == 'Windows') {
            exec('start ' . $link);
        }
        if (PHP_OS_FAMILY == 'Linux') {
            exec('xdg-open ' . $link);
        }
    }
}
