<?php

use LakM\Commenter\Tests\Docs\Support\DocsTestSupport;
use Symfony\Component\Process\Process;

function docsCli(array $arguments): Process
{
    return new Process(
        [PHP_BINARY, 'tools/docs/generate.php', ...$arguments],
        DocsTestSupport::root(),
        null,
        null,
        120,
    );
}

it('registers the docs:generate composer script and autoload mapping', function () {
    $root = DocsTestSupport::root();
    $composer = json_decode((string) file_get_contents($root . '/composer.json'), true, flags: JSON_THROW_ON_ERROR);

    expect($composer['scripts']['docs:generate'] ?? null)->toBe('php tools/docs/generate.php')
        ->and($composer['autoload-dev']['psr-4']['LakM\\Commenter\\Docs\\'] ?? null)->toBe('tools/docs/src/');
});

it('prints usage for --help and exits successfully', function () {
    $process = docsCli(['--help']);
    $process->run();

    expect($process->getExitCode())->toBe(0)
        ->and($process->getOutput())->toContain('Usage: composer docs:generate')
        ->and($process->getOutput())->toContain('--summary=<file>')
        ->and($process->getOutput())->toContain('--check');
});

it('fails with exit code 2 for unknown options and missing option values', function () {
    $unknown = docsCli(['--nope']);
    $unknown->run();

    expect($unknown->getExitCode())->toBe(2)
        ->and($unknown->getErrorOutput())->toContain('Unknown option: --nope');

    $missing = docsCli(['--output']);
    $missing->run();

    expect($missing->getExitCode())->toBe(2)
        ->and($missing->getErrorOutput())->toContain('Missing value for --output');

    $missingSummary = docsCli(['--summary']);
    $missingSummary->run();

    expect($missingSummary->getExitCode())->toBe(2)
        ->and($missingSummary->getErrorOutput())->toContain('Missing value for --summary');
});

it('generates docs, updates SUMMARY.md, and supports --check from the CLI', function () {
    $workspace = DocsTestSupport::tempDir();
    $output = $workspace . '/backend';
    $summary = $workspace . '/SUMMARY.md';
    file_put_contents($summary, "# Summary\n\n## Overview\n\n* [Home](README.md)\n");

    try {
        $generate = docsCli([
            '--output=' . $output,
            '--summary=' . $summary,
        ]);
        $generate->run();

        expect($generate->getExitCode())->toBe(0)
            ->and($generate->getOutput())->toContain('Generated 11 docs in ')
            ->and($generate->getOutput())->toContain('Updated SUMMARY section in ')
            ->and(is_file($output . '/README.md'))->toBeTrue()
            ->and(is_file($output . '/.commenter-docs-manifest.json'))->toBeTrue()
            ->and((string) file_get_contents($summary))->toContain('* [Actions](backend/actions.md)');

        $second = docsCli([
            '--output',
            $output,
            '--summary',
            $summary,
        ]);
        $second->run();

        expect($second->getExitCode())->toBe(0)
            ->and($second->getOutput())->toContain('SUMMARY section in ')
            ->and($second->getOutput())->toContain('is already up to date');

        $check = docsCli([
            '--output=' . $output,
            '--summary=' . $summary,
            '--check',
        ]);
        $check->run();

        expect($check->getExitCode())->toBe(0)
            ->and($check->getOutput())->toBe("Documentation is up to date.\n");

        file_put_contents($output . '/actions.md', "changed\n");

        $staleCheck = docsCli([
            '--output=' . $output,
            '--summary=' . $summary,
            '--check',
        ]);
        $staleCheck->run();

        expect($staleCheck->getExitCode())->toBe(1)
            ->and($staleCheck->getOutput())->toContain('Documentation is out of date:')
            ->and($staleCheck->getOutput())->toContain(' - outdated: actions.md');
    } finally {
        DocsTestSupport::removeDir($workspace);
    }
});

it('requires --force for non-empty unmanaged CLI output directories', function () {
    $workspace = DocsTestSupport::tempDir();
    $output = $workspace . '/manual';
    mkdir($output);
    file_put_contents($output . '/keep.txt', "keep\n");

    try {
        $blocked = docsCli(['--output=' . $output]);
        $blocked->run();

        expect($blocked->getExitCode())->toBe(1)
            ->and($blocked->getErrorOutput())->toContain('pass --force')
            ->and(is_file($output . '/README.md'))->toBeFalse();

        $forced = docsCli(['--output=' . $output, '--force']);
        $forced->run();

        expect($forced->getExitCode())->toBe(0)
            ->and(is_file($output . '/README.md'))->toBeTrue()
            ->and((string) file_get_contents($output . '/keep.txt'))->toBe("keep\n");
    } finally {
        DocsTestSupport::removeDir($workspace);
    }
});
