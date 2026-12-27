<?php

namespace LakM\Commenter\Docs;

use RuntimeException;

final class DocGenerator
{
    public const MANIFEST_FILE = '.commenter-docs-manifest.json';

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, string>  $overrides
     */
    public function __construct(
        private readonly string $root,
        private readonly array $config,
        private readonly array $overrides = [],
    ) {
    }

    /**
     * @return array{
     *     files: array<string, string>,
     *     summary: ?string,
     *     summary_path: ?string,
     *     output: string
     * }
     */
    public function build(?string $outputPath = null, ?string $summaryPath = null): array
    {
        $root = rtrim($this->normalizePath($this->root), '/');
        $output = $this->resolvePath($outputPath ?? (string) ($this->config['output'] ?? 'docs/backend'));
        $pagesConfig = $this->config['pages'] ?? [];

        if (!is_array($pagesConfig) || $pagesConfig === []) {
            throw new RuntimeException('No documentation pages are configured.');
        }

        foreach (array_keys($pagesConfig) as $key) {
            if (!is_string($key) || !preg_match('/^[A-Za-z0-9_-]+$/', $key)) {
                throw new RuntimeException("Invalid docs page key: {$key}");
            }
        }

        $extractor = new ClassDocExtractor(
            root: $this->root,
            namespacePrefix: (string) ($this->config['namespace'] ?? 'LakM\\Commenter\\'),
            sourceRoot: (string) ($this->config['source_root'] ?? 'src'),
            exclude: $this->config['exclude'] ?? [],
            overrides: $this->overrides,
        );

        $renderer = new MarkdownRenderer();
        $files = [];
        $resolvedPages = [];

        foreach ($pagesConfig as $key => $page) {
            if (!is_array($page)) {
                throw new RuntimeException("Invalid configuration for docs page: {$key}");
            }

            $introPath = isset($page['intro']) ? (string) $page['intro'] : '';
            $introFile = $introPath !== '' ? $root . '/' . ltrim($introPath, '/') : '';

            if ($introFile === '' || !is_file($introFile)) {
                throw new RuntimeException("Docs intro file not found for page '{$key}': {$introPath}");
            }

            $intro = (string) file_get_contents($introFile);
            $sources = $page['sources'] ?? [];

            if (!is_array($sources)) {
                throw new RuntimeException("Invalid sources for docs page '{$key}'.");
            }

            $classes = $sources !== [] ? $extractor->extractSources($sources) : [];

            if ($sources !== [] && $classes === []) {
                throw new RuntimeException("No classes found for docs page '{$key}'.");
            }

            $resolvedPages[$key] = [
                'title' => (string) ($page['title'] ?? $key),
                'description' => (string) ($page['description'] ?? ''),
            ];

            $filename = MarkdownRenderer::pageFileName($key);
            $files[$filename] = $renderer->renderPage($key, $page, $intro, $classes, $pagesConfig);
        }

        $summary = null;
        $resolvedSummaryPath = null;

        if ($summaryPath !== null && $summaryPath !== '') {
            $resolvedSummaryPath = $this->resolvePath($summaryPath);
            $existing = is_file($resolvedSummaryPath)
                ? (string) file_get_contents($resolvedSummaryPath)
                : '';
            $links = [];

            foreach ($resolvedPages as $key => $page) {
                $filename = MarkdownRenderer::pageFileName($key);
                $links[$page['title']] = self::relativePath(
                    dirname($resolvedSummaryPath),
                    $output . '/' . $filename,
                );
            }

            $summary = SummaryUpdater::update($existing, $links, 'Backend');
        }

        return [
            'files' => $files,
            'summary' => $summary,
            'summary_path' => $resolvedSummaryPath,
            'output' => $output,
        ];
    }

    /**
     * @return array{
     *     check: bool,
     *     issues: array<int, string>,
     *     files: array<int, string>,
     *     output: string,
     *     summary_path: ?string,
     *     summary_updated?: bool
     * }
     */
    public function generate(
        ?string $outputPath = null,
        ?string $summaryPath = null,
        bool $check = false,
        bool $clean = true,
        bool $force = false,
    ): array {
        $built = $this->build($outputPath, $summaryPath);
        $output = $built['output'];
        $files = $built['files'];
        $summary = $built['summary'];
        $resolvedSummaryPath = $built['summary_path'];

        if ($check) {
            $issues = [];

            foreach ($files as $filename => $content) {
                $path = $output . '/' . $filename;

                if (!is_file($path)) {
                    $issues[] = "missing: {$filename}";
                    continue;
                }

                $current = str_replace(["\r\n", "\r"], "\n", (string) file_get_contents($path));

                if ($current !== $content) {
                    $issues[] = "outdated: {$filename}";
                }
            }

            $manifest = $this->readManifest($output);

            foreach ($manifest['files'] ?? [] as $oldFile) {
                if (!is_string($oldFile) || isset($files[$oldFile])) {
                    continue;
                }

                if (is_file($output . '/' . $oldFile)) {
                    $issues[] = "stale: {$oldFile}";
                }
            }

            if ($summary !== null && $resolvedSummaryPath !== null) {
                $existing = is_file($resolvedSummaryPath)
                    ? str_replace(["\r\n", "\r"], "\n", (string) file_get_contents($resolvedSummaryPath))
                    : '';

                if ($existing !== $summary) {
                    $issues[] = 'outdated: ' . $this->displayPath($resolvedSummaryPath);
                }
            }

            return [
                'check' => true,
                'issues' => $issues,
                'files' => array_keys($files),
                'output' => $output,
                'summary_path' => $resolvedSummaryPath,
            ];
        }

        if (is_file($output)) {
            throw new RuntimeException("Docs output path is a file: {$this->displayPath($output)}");
        }

        $manifestPath = $output . '/' . self::MANIFEST_FILE;

        if (is_dir($output)) {
            $entries = array_values(array_diff(scandir($output) ?: [], ['.', '..']));
            $managed = is_file($manifestPath);

            if ($entries !== [] && !$managed && !$force) {
                throw new RuntimeException(
                    "Output directory '{$this->displayPath($output)}' is not empty and is not managed by the docs generator. "
                    . 'Use an empty directory or pass --force.'
                );
            }
        } else {
            if (!mkdir($output, 0775, true) && !is_dir($output)) {
                throw new RuntimeException("Unable to create docs output directory: {$this->displayPath($output)}");
            }
        }

        $oldManifest = $this->readManifest($output);
        $manifestFiles = array_keys($files);

        if ($clean) {
            foreach ($oldManifest['files'] ?? [] as $oldFile) {
                if (!is_string($oldFile) || !$this->isSafeRelativePath($oldFile)) {
                    continue;
                }

                $oldPath = $output . '/' . $oldFile;

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
        } elseif (isset($oldManifest['files']) && is_array($oldManifest['files'])) {
            foreach ($oldManifest['files'] as $oldFile) {
                if (is_string($oldFile) && $this->isSafeRelativePath($oldFile) && is_file($output . '/' . $oldFile)) {
                    $manifestFiles[] = $oldFile;
                }
            }
        }

        foreach ($files as $filename => $content) {
            $this->putFile($output . '/' . $filename, $content);
        }

        $manifestFiles = array_values(array_unique($manifestFiles));
        sort($manifestFiles);

        $manifest = [
            'generator' => 'lakm/commenter-docs',
            'files' => $manifestFiles,
        ];

        $this->putFile(
            $manifestPath,
            json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n"
        );

        $summaryUpdated = false;

        if ($summary !== null && $resolvedSummaryPath !== null) {
            $existing = is_file($resolvedSummaryPath)
                ? str_replace(["\r\n", "\r"], "\n", (string) file_get_contents($resolvedSummaryPath))
                : null;

            if ($existing !== $summary) {
                $summaryDir = dirname($resolvedSummaryPath);

                if (!is_dir($summaryDir) && !mkdir($summaryDir, 0775, true) && !is_dir($summaryDir)) {
                    throw new RuntimeException("Unable to create summary directory: {$summaryDir}");
                }

                $this->putFile($resolvedSummaryPath, $summary);
                $summaryUpdated = true;
            }
        }

        return [
            'check' => false,
            'issues' => [],
            'files' => array_keys($files),
            'output' => $output,
            'summary_path' => $resolvedSummaryPath,
            'summary_updated' => $summaryUpdated,
        ];
    }

    /**
     * @return array{files?: array<int, string>}
     */
    private function readManifest(string $output): array
    {
        $path = $output . '/' . self::MANIFEST_FILE;

        if (!is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function putFile(string $path, string $content): void
    {
        if (file_put_contents($path, $content) === false) {
            throw new RuntimeException("Unable to write docs file: {$path}");
        }
    }

    private function isSafeRelativePath(string $path): bool
    {
        $path = str_replace('\\', '/', $path);

        return $path !== ''
            && !str_starts_with($path, '/')
            && !preg_match('#(^|/)\.\.(/|$)#', $path)
            && !preg_match('#^[A-Za-z]:#', $path);
    }

    private function resolvePath(string $path): string
    {
        $path = trim($path);

        if ($path === '') {
            throw new RuntimeException('Docs path cannot be empty.');
        }

        $normalized = $this->normalizePath($path);

        if (preg_match('#^(?:[A-Za-z]:/|//|/)#', $normalized)) {
            return rtrim($normalized, '/') ?: $normalized;
        }

        return rtrim($this->normalizePath($this->root), '/') . '/' . trim($normalized, '/');
    }

    private function displayPath(string $path): string
    {
        $root = rtrim($this->normalizePath($this->root), '/') . '/';
        $path = $this->normalizePath($path);

        return str_starts_with($path, $root) ? substr($path, strlen($root)) : $path;
    }

    private function normalizePath(string $path): string
    {
        return str_replace('\\', '/', $path);
    }

    public static function relativePath(string $fromDir, string $toPath): string
    {
        $from = trim(str_replace('\\', '/', $fromDir), '/');
        $to = trim(str_replace('\\', '/', $toPath), '/');
        $fromParts = $from === '' ? [] : explode('/', $from);
        $toParts = $to === '' ? [] : explode('/', $to);

        while ($fromParts !== [] && $toParts !== [] && strcasecmp($fromParts[0], $toParts[0]) === 0) {
            array_shift($fromParts);
            array_shift($toParts);
        }

        $relative = str_repeat('../', count($fromParts)) . implode('/', $toParts);

        return str_replace(' ', '%20', $relative);
    }
}
