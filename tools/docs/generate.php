#!/usr/bin/env php
<?php

declare(strict_types=1);

use LakM\Commenter\Docs\DocGenerator;

$root = dirname(__DIR__, 2);
$autoload = $root . '/vendor/autoload.php';

if (!is_file($autoload)) {
    fwrite(STDERR, "Run composer install before generating docs.\n");
    exit(1);
}

require $autoload;

$config = require __DIR__ . '/config.php';
$overridesFile = __DIR__ . '/overrides.php';
$overrides = is_file($overridesFile) ? require $overridesFile : [];

$options = [
    'output' => $config['output'] ?? 'docs/backend',
    'summary' => null,
    'check' => false,
    'clean' => true,
    'force' => false,
    'help' => false,
];

$args = array_slice($argv, 1);

for ($i = 0; $i < count($args); $i++) {
    $arg = $args[$i];

    if ($arg === '--help' || $arg === '-h') {
        $options['help'] = true;
    } elseif ($arg === '--check') {
        $options['check'] = true;
    } elseif ($arg === '--no-clean') {
        $options['clean'] = false;
    } elseif ($arg === '--force') {
        $options['force'] = true;
    } elseif (str_starts_with($arg, '--output=')) {
        $options['output'] = substr($arg, strlen('--output='));
    } elseif ($arg === '--output') {
        $options['output'] = $args[++$i] ?? null;

        if ($options['output'] === null) {
            fwrite(STDERR, "Missing value for --output.\n");
            exit(2);
        }
    } elseif (str_starts_with($arg, '--summary=')) {
        $options['summary'] = substr($arg, strlen('--summary='));
    } elseif ($arg === '--summary') {
        $options['summary'] = $args[++$i] ?? null;

        if ($options['summary'] === null) {
            fwrite(STDERR, "Missing value for --summary.\n");
            exit(2);
        }
    } else {
        fwrite(STDERR, "Unknown option: {$arg}\n");
        $options['help'] = true;
        $options['invalid'] = true;
    }
}

if ($options['help']) {
    $usage = <<<'TXT'
Usage: composer docs:generate -- [options]

Generates backend API documentation for the package as GitBook-compatible Markdown.

Options:
  --output=<dir>    Output directory (default: docs/backend)
  --summary=<file>  GitBook SUMMARY.md file to update with a managed ## Backend section
  --check           Verify generated docs are up to date without writing
  --no-clean        Keep stale previously generated files
  --force           Allow writing into a non-empty unmanaged directory
  -h, --help        Show this help

Examples:
  composer docs:generate
  composer docs:generate -- --output=docs/backend
  composer docs:generate -- --output=docs-repo/backend --summary=docs-repo/SUMMARY.md

TXT;

    fwrite(isset($options['invalid']) ? STDERR : STDOUT, $usage);
    exit(isset($options['invalid']) ? 2 : 0);
}

try {
    $generator = new DocGenerator($root, $config, $overrides);

    if ($options['check']) {
        $result = $generator->generate(
            outputPath: (string) $options['output'],
            summaryPath: $options['summary'],
            check: true,
        );

        if ($result['issues'] !== []) {
            fwrite(STDOUT, "Documentation is out of date:\n");

            foreach ($result['issues'] as $issue) {
                fwrite(STDOUT, " - {$issue}\n");
            }

            exit(1);
        }

        fwrite(STDOUT, "Documentation is up to date.\n");
        exit(0);
    }

    $result = $generator->generate(
        outputPath: (string) $options['output'],
        summaryPath: $options['summary'],
        check: false,
        clean: (bool) $options['clean'],
        force: (bool) $options['force'],
    );

    $displayOutput = str_replace('\\', '/', (string) $result['output']);
    $displayOutput = str_starts_with($displayOutput, str_replace('\\', '/', $root) . '/')
        ? substr($displayOutput, strlen(str_replace('\\', '/', $root)) + 1)
        : $displayOutput;

    fwrite(STDOUT, 'Generated ' . count($result['files']) . " docs in {$displayOutput}\n");

    if ($result['summary_path'] !== null) {
        $displaySummary = str_replace('\\', '/', (string) $result['summary_path']);
        $displaySummary = str_starts_with($displaySummary, str_replace('\\', '/', $root) . '/')
            ? substr($displaySummary, strlen(str_replace('\\', '/', $root)) + 1)
            : $displaySummary;

        fwrite(
            STDOUT,
            $result['summary_updated']
                ? "Updated SUMMARY section in {$displaySummary}\n"
                : "SUMMARY section in {$displaySummary} is already up to date\n"
        );
    }

    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n");
    exit(1);
}
