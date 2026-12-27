<?php

namespace LakM\Commenter\Tests\Docs\Support;

use Illuminate\Filesystem\Filesystem;
use RuntimeException;

final class DocsTestSupport
{
    public static function root(): string
    {
        return dirname(__DIR__, 3);
    }

    public static function tempDir(string $prefix = 'commenter-docs-'): string
    {
        $dir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $prefix
            . bin2hex(random_bytes(6));

        if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Unable to create temp dir: {$dir}");
        }

        return $dir;
    }

    public static function removeDir(?string $dir): void
    {
        if ($dir === null || $dir === '' || !is_dir($dir)) {
            return;
        }

        (new Filesystem())->deleteDirectory($dir);
    }

    public static function normalize(string $path): string
    {
        return str_replace('\\', '/', $path);
    }
}
