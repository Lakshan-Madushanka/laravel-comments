<?php

namespace LakM\Commenter\Themes;

use InvalidArgumentException;

class Theme
{
    /**
     * @param  array<string, string>  $definitions
     */
    public function __construct(
        protected string $name,
        protected array $definitions,
    ) {
    }

    public static function current(): self
    {
        return static::make((string) config('commenter.theme', 'default'));
    }

    public static function make(string $name): self
    {
        $name = static::normalizeName($name);

        $path = static::resolvePath($name);

        if ($path === null) {
            if ($name !== 'default') {
                $path = static::resolvePath('default');
            }
        }

        if ($path === null) {
            throw new InvalidArgumentException("Commenter theme [{$name}] was not found.");
        }

        /** @var mixed $definitions */
        $definitions = require $path;

        if (!is_array($definitions)) {
            throw new InvalidArgumentException("Commenter theme [{$name}] must return an array of class strings.");
        }

        $definitions = array_filter(
            $definitions,
            static fn ($value, $key) => is_string($key) && is_string($value),
            ARRAY_FILTER_USE_BOTH,
        );

        return new self($name, $definitions);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function get(string $key, string $default = ''): string
    {
        return $this->definitions[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return $this->get($key) !== '';
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        return $this->definitions;
    }

    protected static function normalizeName(string $name): string
    {
        $name = trim($name);

        return preg_replace('/[^A-Za-z0-9_-]/', '', $name) ?: 'default';
    }

    protected static function resolvePath(string $name): ?string
    {
        $candidates = [];

        $configuredPath = config("commenter.theme_paths.{$name}");

        if (is_string($configuredPath) && $configuredPath !== '') {
            $candidates[] = $configuredPath;
        }

        $candidates[] = resource_path("themes/commenter/{$name}.php");
        $candidates[] = resource_path("themes/{$name}.php");
        $candidates[] = dirname(__DIR__, 2) . "/resources/themes/{$name}.php";

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
