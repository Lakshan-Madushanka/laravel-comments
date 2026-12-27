<?php

use LakM\Commenter\Docs\DocGenerator;
use LakM\Commenter\Tests\Docs\Support\DocsTestSupport;

function docsGenerator(): DocGenerator
{
    $root = DocsTestSupport::root();

    return new DocGenerator(
        root: $root,
        config: require $root . '/tools/docs/config.php',
        overrides: require $root . '/tools/docs/overrides.php',
    );
}

it('generates all configured pages and a deterministic manifest', function () {
    $root = DocsTestSupport::root();
    $output = DocsTestSupport::tempDir();

    try {
        $generator = docsGenerator();
        $result = $generator->generate($output);

        $expectedFiles = [
            'README.md',
            'actions.md',
            'queries.md',
            'traits.md',
            'models.md',
            'builders.md',
            'events.md',
            'data-enums.md',
            'contracts-policies.md',
            'reactions.md',
            'utilities.md',
        ];

        expect($result['files'])->toBe($expectedFiles)
            ->and($result['output'])->toBe(DocsTestSupport::normalize($output))
            ->and($result['summary_path'])->toBeNull();

        $manifestPath = $output . '/' . DocGenerator::MANIFEST_FILE;

        expect(is_file($manifestPath))->toBeTrue();

        $manifest = json_decode((string) file_get_contents($manifestPath), true);

        $sorted = $expectedFiles;
        sort($sorted);

        expect($manifest)->toBe([
            'generator' => 'lakm/commenter-docs',
            'files' => $sorted,
        ]);

        $firstRun = [];

        foreach ($expectedFiles as $file) {
            $content = (string) file_get_contents($output . '/' . $file);
            $firstRun[$file] = $content;

            expect($content)->not->toContain("\r")
                ->and($content)->not->toContain(DocsTestSupport::normalize($root))
                ->and($content)->toEndWith("\n");
        }

        expect($firstRun['README.md'])->toStartWith("---\ndescription: \"Using Commenter backend features directly from PHP.\"\n---\n\n# Backend Overview")
            ->and($firstRun['README.md'])->toContain('## Backend areas')
            ->and($firstRun['README.md'])->not->toContain('## API Reference')
            ->and($firstRun['actions.md'])->toContain('## API Reference')
            ->and($firstRun['actions.md'])->toContain('### `LakM\\Commenter\\Actions\\Comment\\CreateAction`')
            ->and($firstRun['actions.md'])->toContain('#### `LakM\\Commenter\\Actions\\Comment\\CreateAction::execute()`')
            ->and($firstRun['actions.md'])->toContain('### `LakM\\Commenter\\Actions\\PinMessageAction`')
            ->and($firstRun['queries.md'])->toContain('### `LakM\\Commenter\\Queries`')
            ->and($firstRun['queries.md'])->toContain('### `LakM\\Commenter\\Abstracts\\AbstractQueries`')
            ->and($firstRun['traits.md'])->toContain('### `LakM\\Commenter\\Concerns\\Commentable`')
            ->and($firstRun['models.md'])->toContain('### `LakM\\Commenter\\Models\\Message`')
            ->and($firstRun['builders.md'])->toContain('### `LakM\\Commenter\\Builders\\MessageBuilder`')
            ->and($firstRun['events.md'])->toContain('### `LakM\\Commenter\\Events\\Reply\\ReplyCreated`')
            ->and($firstRun['events.md'])->not->toContain('::dispatch()')
            ->and($firstRun['data-enums.md'])->toContain('### `LakM\\Commenter\\Enums\\Sort`')
            ->and($firstRun['contracts-policies.md'])->toContain('### `LakM\\Commenter\\Contracts\\CommentableContract`')
            ->and($firstRun['contracts-policies.md'])->not->toContain('### `LakM\\Commenter\\Policies\\Concerns\\CanManipulate`')
            ->and($firstRun['reactions.md'])->toContain('### `LakM\\Commenter\\Reactions\\ReactionManager`')
            ->and($firstRun['reactions.md'])->toContain('### `LakM\\Commenter\\Facades\\SecureGuestMode`')
            ->and($firstRun['utilities.md'])->toContain('### `LakM\\Commenter\\ModelResolver`')
            ->and($firstRun['utilities.md'])->toContain('### `LakM\\Commenter\\Exceptions\\InvalidModelException`');

        $secondResult = $generator->generate($output);

        foreach ($expectedFiles as $file) {
            expect((string) file_get_contents($output . '/' . $file))->toBe($firstRun[$file]);
        }

        expect($secondResult['files'])->toBe($expectedFiles);
    } finally {
        DocsTestSupport::removeDir($output);
    }
});

it('checks generated output and updates SUMMARY.md idempotently', function () {
    $workspace = DocsTestSupport::tempDir();
    $output = $workspace . '/backend';
    $summary = $workspace . '/SUMMARY.md';
    $existingSummary = "# Summary\n\n## Overview\n\n* [Home](README.md)\n\n***\n\n## Roadmap\n\n* [Roadmap](roadmap.md)\n";
    file_put_contents($summary, $existingSummary);

    try {
        $generator = docsGenerator();
        $result = $generator->generate($output, $summary);

        expect($result['summary_updated'])->toBeTrue()
            ->and($result['summary_path'])->toBe(DocsTestSupport::normalize($summary));

        $summaryContent = (string) file_get_contents($summary);

        expect($summaryContent)->toContain("## Overview\n\n* [Home](README.md)")
            ->and($summaryContent)->toContain("## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n")
            ->and($summaryContent)->toContain("* [Actions](backend/actions.md)\n* [Queries](backend/queries.md)")
            ->and($summaryContent)->toContain("* [Utilities & Exceptions](backend/utilities.md)\n\n***\n\n## Roadmap")
            ->and(substr_count($summaryContent, '## Backend'))->toBe(1);

        $second = $generator->generate($output, $summary);
        expect($second['summary_updated'])->toBeFalse();

        $check = $generator->generate($output, $summary, check: true);
        expect($check['issues'])->toBe([]);

        file_put_contents($output . '/actions.md', "modified\n");
        unlink($output . '/events.md');

        $manifestPath = $output . '/' . DocGenerator::MANIFEST_FILE;
        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $manifest['files'][] = 'stale-page.md';
        file_put_contents($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT));
        file_put_contents($output . '/stale-page.md', "stale\n");

        file_put_contents($summary, "# Summary\n");

        $issues = $generator->generate($output, $summary, check: true)['issues'];

        expect($issues)->toContain('outdated: actions.md')
            ->and($issues)->toContain('missing: events.md')
            ->and($issues)->toContain('stale: stale-page.md');

        $summaryIssues = array_values(array_filter(
            $issues,
            static fn (string $issue): bool => str_contains($issue, 'SUMMARY.md'),
        ));

        expect($summaryIssues)->toHaveCount(1)
            ->and($summaryIssues[0])->toStartWith('outdated: ');

        expect(is_file($output . '/events.md'))->toBeFalse()
            ->and((string) file_get_contents($output . '/actions.md'))->toBe("modified\n")
            ->and((string) file_get_contents($summary))->toBe("# Summary\n");
    } finally {
        DocsTestSupport::removeDir($workspace);
    }
});

it('cleans stale files listed in the manifest and ignores unsafe paths', function () {
    $workspace = DocsTestSupport::tempDir();
    $output = $workspace . '/backend';
    $outside = $workspace . '/outside.txt';

    try {
        $generator = docsGenerator();
        $generator->generate($output);

        file_put_contents($outside, "keep me\n");

        $manifestPath = $output . '/' . DocGenerator::MANIFEST_FILE;
        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $manifest['files'][] = 'stale.md';
        $manifest['files'][] = '../outside.txt';
        $manifest['files'][] = ['not-a-string'];
        file_put_contents($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT));
        file_put_contents($output . '/stale.md', "stale\n");

        $generator->generate($output);

        expect(is_file($output . '/stale.md'))->toBeFalse()
            ->and(is_file($outside))->toBeTrue()
            ->and((string) file_get_contents($outside))->toBe("keep me\n");

        $newManifest = json_decode((string) file_get_contents($manifestPath), true);

        expect($newManifest['files'])->not->toContain('stale.md')
            ->and($newManifest['files'])->not->toContain('../outside.txt');
    } finally {
        DocsTestSupport::removeDir($workspace);
    }
});

it('can keep stale files when clean is disabled', function () {
    $output = DocsTestSupport::tempDir();

    try {
        $generator = docsGenerator();
        $generator->generate($output);
        file_put_contents($output . '/stale.md', "stale\n");

        $manifestPath = $output . '/' . DocGenerator::MANIFEST_FILE;
        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $manifest['files'][] = 'stale.md';
        file_put_contents($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT));

        $generator->generate($output, clean: false);

        expect(is_file($output . '/stale.md'))->toBeTrue();

        $manifest = json_decode((string) file_get_contents($manifestPath), true);

        expect($manifest['files'])->toContain('stale.md')
            ->and($manifest['files'])->toContain('actions.md');
    } finally {
        DocsTestSupport::removeDir($output);
    }
});

it('guards non-empty unmanaged directories and rejects file targets', function () {
    $workspace = DocsTestSupport::tempDir();
    $output = $workspace . '/manual';
    $fileTarget = $workspace . '/not-a-dir';

    mkdir($output);
    file_put_contents($output . '/notes.txt', "keep\n");
    file_put_contents($fileTarget, "file\n");

    try {
        $generator = docsGenerator();

        expect(fn () => $generator->generate($output))
            ->toThrow(RuntimeException::class, 'Use an empty directory or pass --force.');

        expect(fn () => $generator->generate($fileTarget))
            ->toThrow(RuntimeException::class);

        $result = $generator->generate($output, force: true);

        expect($result['files'])->toContain('README.md')
            ->and((string) file_get_contents($output . '/notes.txt'))->toBe("keep\n")
            ->and(is_file($output . '/' . DocGenerator::MANIFEST_FILE))->toBeTrue();
    } finally {
        DocsTestSupport::removeDir($workspace);
    }
});

it('rejects invalid page keys and missing intro files', function () {
    $root = DocsTestSupport::root();
    $config = require $root . '/tools/docs/config.php';
    $overrides = require $root . '/tools/docs/overrides.php';
    $output = DocsTestSupport::tempDir();

    try {
        $badConfig = $config;
        $badConfig['pages'] = ['../evil' => $config['pages']['README']];

        expect(fn () => (new DocGenerator($root, $badConfig, $overrides))->generate($output))
            ->toThrow(RuntimeException::class, 'Invalid docs page key');

        $missingIntroConfig = $config;
        $missingIntroConfig['pages'] = [
            'README' => [
                'title' => 'Missing',
                'description' => 'Missing intro.',
                'intro' => 'tools/docs/content/does-not-exist.md',
                'sources' => [],
            ],
        ];

        expect(fn () => (new DocGenerator($root, $missingIntroConfig, $overrides))->generate($output))
            ->toThrow(RuntimeException::class, 'Docs intro file not found');
    } finally {
        DocsTestSupport::removeDir($output);
    }
});

it('computes relative links for summary files in other directories', function () {
    expect(DocGenerator::relativePath('docs-repo', 'docs-repo/backend/README.md'))
        ->toBe('backend/README.md')
        ->and(DocGenerator::relativePath('docs-repo/docs', 'docs-repo/backend/README.md'))
        ->toBe('../backend/README.md')
        ->and(DocGenerator::relativePath('C:/project/docs-repo', 'C:/project/docs-repo/backend/actions.md'))
        ->toBe('backend/actions.md');
});
