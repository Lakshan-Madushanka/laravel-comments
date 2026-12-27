<?php

namespace LakM\Commenter\Docs;

use FilesystemIterator;
use ReflectionClass;
use ReflectionEnum;
use ReflectionEnumBackedCase;
use ReflectionMethod;
use ReflectionParameter;
use ReflectionProperty;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

final class ClassDocExtractor
{
    /**
     * @param  array<string, string>  $overrides
     * @param  array<int, string>  $exclude
     */
    public function __construct(
        private readonly string $root,
        private readonly string $namespacePrefix = 'LakM\\Commenter\\',
        private readonly string $sourceRoot = 'src',
        private readonly array $exclude = [],
        private readonly array $overrides = [],
    ) {
    }

    /**
     * @param  array<int, string>  $sources
     * @return array<int, array<string, mixed>>
     */
    public function extractSources(array $sources): array
    {
        $reflections = [];
        $seen = [];

        foreach ($sources as $source) {
            $path = $this->root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $source);

            if (!file_exists($path)) {
                throw new RuntimeException("Docs source path not found: {$source}");
            }

            foreach ($this->discoverFiles($path) as $file) {
                $fqcn = $this->fqcnFromFile($file);

                if (isset($seen[$fqcn])) {
                    continue;
                }

                if (in_array($fqcn, $this->exclude, true)) {
                    continue;
                }

                if (!class_exists($fqcn) && !interface_exists($fqcn) && !trait_exists($fqcn) && !enum_exists($fqcn)) {
                    throw new RuntimeException("Unable to autoload class for docs: {$fqcn} ({$file})");
                }

                $seen[$fqcn] = true;
                $reflections[] = new ReflectionClass($fqcn);
            }
        }

        usort(
            $reflections,
            static fn (ReflectionClass $a, ReflectionClass $b): int => strcmp($a->getName(), $b->getName())
        );

        return array_map(
            fn (ReflectionClass $reflection): array => $this->extractClass($reflection),
            $reflections
        );
    }

    /**
     * @param  array<int, string>  $sources
     * @return array<int, string>
     */
    public function filesForSources(array $sources): array
    {
        $files = [];

        foreach ($sources as $source) {
            $path = $this->root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $source);

            if (!file_exists($path)) {
                throw new RuntimeException("Docs source path not found: {$source}");
            }

            foreach ($this->discoverFiles($path) as $file) {
                $files[] = $file;
            }
        }

        sort($files);

        return $files;
    }

    /**
     * @return array<int, string>
     */
    private function discoverFiles(string $path): array
    {
        if (is_file($path)) {
            return [$this->normalizePath($path)];
        }

        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
        );

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
                $files[] = $this->normalizePath($file->getPathname());
            }
        }

        sort($files);

        return $files;
    }

    private function normalizePath(string $path): string
    {
        return str_replace('\\', '/', $path);
    }

    private function fqcnFromFile(string $file): string
    {
        $relative = $this->relativeToRoot($file);
        $prefix = trim(str_replace('\\', '/', $this->sourceRoot), '/') . '/';

        if (!str_starts_with($relative, $prefix)) {
            throw new RuntimeException("Docs source file must live under {$this->sourceRoot}/: {$file}");
        }

        $classPath = substr($relative, strlen($prefix));
        $classPath = preg_replace('/\.php$/', '', $classPath) ?? $classPath;

        return $this->namespacePrefix . str_replace('/', '\\', $classPath);
    }

    private function relativeToRoot(string $file): string
    {
        $root = rtrim($this->normalizePath($this->root), '/');
        $file = $this->normalizePath($file);

        if (str_starts_with($file, $root . '/')) {
            return substr($file, strlen($root) + 1);
        }

        return $file;
    }

    /**
     * @return array<string, mixed>
     */
    private function extractClass(ReflectionClass $reflection): array
    {
        $fqcn = $reflection->getName();
        $doc = DocblockParser::parse($reflection->getDocComment());
        $ctorParams = [];
        $ctorParamDocs = [];
        $constructor = $reflection->getConstructor();

        if ($constructor !== null) {
            foreach ($constructor->getParameters() as $parameter) {
                $ctorParams[$parameter->getName()] = $parameter;
            }

            $ctorDoc = DocblockParser::parse($constructor->getDocComment());

            foreach ($ctorDoc['params'] as $paramDoc) {
                $ctorParamDocs[$paramDoc['name']] = $paramDoc;
            }
        }

        $kind = $this->classKind($reflection);
        $parent = $reflection->getParentClass();

        return [
            'fqcn' => $fqcn,
            'name' => $reflection->getShortName(),
            'kind' => $kind,
            'abstract' => $reflection->isAbstract() && !$reflection->isInterface() && !$reflection->isTrait(),
            'final' => $reflection->isFinal(),
            'readonly' => $reflection->isReadOnly(),
            'summary' => $this->overrides[$fqcn] ?? $doc['summary'],
            'description' => $doc['description'],
            'file' => $this->relativeToRoot($reflection->getFileName() ?: ''),
            'parent' => $parent !== false ? $parent->getName() : null,
            'interfaces' => $this->sorted($reflection->getInterfaceNames()),
            'traits' => $this->sorted($reflection->getTraitNames()),
            'properties' => $this->extractProperties($reflection, $fqcn, $ctorParams, $ctorParamDocs),
            'constants' => $this->extractConstants($reflection, $fqcn),
            'enumCases' => $this->extractEnumCases($reflection, $fqcn),
            'magicProperties' => $this->extractMagicProperties($doc),
            'magicMethods' => $this->extractMagicMethods($doc),
            'methods' => $this->extractMethods($reflection, $fqcn),
        ];
    }

    private function classKind(ReflectionClass $reflection): string
    {
        if ($reflection->isInterface()) {
            return 'interface';
        }

        if ($reflection->isTrait()) {
            return 'trait';
        }

        if ($reflection->isEnum()) {
            $backingType = (new ReflectionEnum($reflection->getName()))->getBackingType();

            return $backingType !== null ? 'backed enum' : 'enum';
        }

        $kind = 'class';

        if ($reflection->isAbstract()) {
            $kind = 'abstract ' . $kind;
        } elseif ($reflection->isFinal()) {
            $kind = 'final ' . $kind;
        }

        if ($reflection->isReadOnly()) {
            $kind = 'readonly ' . $kind;
        }

        return $kind;
    }

    /**
     * @param  array<string, ReflectionParameter>  $ctorParams
     * @param  array<string, array{type: string, name: string, description: string}>  $ctorParamDocs
     * @return array<int, array<string, mixed>>
     */
    private function extractProperties(
        ReflectionClass $reflection,
        string $fqcn,
        array $ctorParams,
        array $ctorParamDocs,
    ): array {
        $properties = [];
        $externalTraitProperties = $this->externalTraitPropertyNames($reflection);

        foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            if ($property->getDeclaringClass()->getName() !== $fqcn) {
                continue;
            }

            $propertyName = $property->getName();

            if (isset($externalTraitProperties[$propertyName])) {
                continue;
            }

            if ($reflection->isEnum() && in_array($propertyName, ['name', 'value'], true)) {
                continue;
            }
            $doc = DocblockParser::parse($property->getDocComment());
            $varDoc = $doc['vars'][0] ?? null;
            $nativeType = (string) $property->getType();
            $type = $varDoc !== null && $varDoc['type'] !== '' ? $varDoc['type'] : $nativeType;
            $description = $doc['summary'] !== '' ? $doc['summary'] : ($doc['description'] !== '' ? $doc['description'] : '');
            $default = null;
            $promoted = false;

            if ($property->hasDefaultValue()) {
                $default = self::formatValue($property->getDefaultValue());
            }

            if (isset($ctorParams[$propertyName])) {
                $parameter = $ctorParams[$propertyName];
                $promoted = $parameter->isPromoted();

                if ($default === null && $promoted && $parameter->isDefaultValueAvailable()) {
                    $default = $parameter->isDefaultValueConstant()
                        ? (string) $parameter->getDefaultValueConstantName()
                        : self::formatValue($parameter->getDefaultValue());
                }

                if ($description === '' && isset($ctorParamDocs[$propertyName])) {
                    $description = $ctorParamDocs[$propertyName]['description'];
                }
            }

            $overrideKey = $fqcn . '::$' . $propertyName;

            if (isset($this->overrides[$overrideKey])) {
                $description = $this->overrides[$overrideKey];
            }

            $properties[] = [
                'name' => $propertyName,
                'type' => $type,
                'nativeType' => $nativeType,
                'default' => $default,
                'description' => $description,
                'readonly' => $property->isReadOnly(),
                'static' => $property->isStatic(),
                'promoted' => $promoted,
            ];
        }

        usort($properties, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return $properties;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractConstants(ReflectionClass $reflection, string $fqcn): array
    {
        $constants = [];

        foreach ($reflection->getReflectionConstants() as $constant) {
            if (!$constant->isPublic() || $constant->getDeclaringClass()->getName() !== $fqcn) {
                continue;
            }

            if ($reflection->isEnum() && $constant->isEnumCase()) {
                continue;
            }

            $doc = DocblockParser::parse($constant->getDocComment());
            $description = $this->overrides[$fqcn . '::' . $constant->getName()] ?? $doc['summary'];

            $constants[] = [
                'name' => $constant->getName(),
                'value' => self::formatValue($constant->getValue()),
                'description' => $description,
            ];
        }

        return $constants;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractEnumCases(ReflectionClass $reflection, string $fqcn): array
    {
        if (!$reflection->isEnum()) {
            return [];
        }

        $enum = new ReflectionEnum($fqcn);
        $cases = [];

        foreach ($enum->getCases() as $case) {
            $description = '';

            if (method_exists($case, 'getDocComment')) {
                $doc = DocblockParser::parse($case->getDocComment());
                $description = $doc['summary'];
            }

            if (isset($this->overrides[$fqcn . '::' . $case->getName()])) {
                $description = $this->overrides[$fqcn . '::' . $case->getName()];
            }

            $cases[] = [
                'name' => $case->getName(),
                'value' => $case instanceof ReflectionEnumBackedCase
                    ? self::formatValue($case->getBackingValue())
                    : null,
                'description' => $description,
            ];
        }

        return $cases;
    }

    /**
     * @param  array<string, mixed>  $doc
     * @return array<int, array<string, mixed>>
     */
    private function extractMagicProperties(array $doc): array
    {
        $properties = [];

        foreach ($doc['properties'] as $property) {
            if (isset($properties[$property['name']])) {
                continue;
            }

            $properties[$property['name']] = $property;
        }

        return array_values($properties);
    }

    /**
     * @param  array<string, mixed>  $doc
     * @return array<int, array<string, mixed>>
     */
    private function extractMagicMethods(array $doc): array
    {
        $methods = [];

        foreach ($doc['methods'] as $method) {
            $key = $method['name'] . '(' . $method['params'] . ')';

            if (isset($methods[$key])) {
                continue;
            }

            $methods[$key] = $method;
        }

        return array_values($methods);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractMethods(ReflectionClass $reflection, string $fqcn): array
    {
        $methods = [];

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->getDeclaringClass()->getName() !== $fqcn) {
                continue;
            }

            if (str_starts_with($method->getName(), '__')) {
                continue;
            }

            if (!$this->isMethodDefinedInPackage($method)) {
                continue;
            }

            $methods[] = $this->extractMethod($reflection, $method, $fqcn);
        }

        usort($methods, static function (array $a, array $b): int {
            return ($a['line'] <=> $b['line']) ?: strcmp($a['name'], $b['name']);
        });

        return $methods;
    }

    /**
     * @return array<string, mixed>
     */
    private function extractMethod(ReflectionClass $reflection, ReflectionMethod $method, string $fqcn): array
    {
        $doc = DocblockParser::parse($method->getDocComment());
        $key = $fqcn . '::' . $method->getName();
        $docParams = [];

        foreach ($doc['params'] as $paramDoc) {
            $docParams[$paramDoc['name']] = $paramDoc;
        }

        $params = [];

        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            $nativeType = (string) $parameter->getType();
            $paramDoc = $docParams[$name] ?? null;
            $type = $paramDoc !== null && $paramDoc['type'] !== '' ? $paramDoc['type'] : $nativeType;
            $default = null;

            if ($parameter->isDefaultValueAvailable()) {
                $default = $parameter->isDefaultValueConstant()
                    ? (string) $parameter->getDefaultValueConstantName()
                    : self::formatValue($parameter->getDefaultValue());
            }

            $params[] = [
                'name' => $name,
                'type' => $type,
                'nativeType' => $nativeType,
                'default' => $default,
                'description' => $paramDoc['description'] ?? '',
                'byRef' => $parameter->isPassedByReference(),
                'variadic' => $parameter->isVariadic(),
            ];
        }

        $returnDoc = $doc['returns'][0] ?? null;
        $nativeReturnType = (string) $method->getReturnType();
        $displayReturnType = $returnDoc !== null && $returnDoc['type'] !== ''
            ? $returnDoc['type']
            : $nativeReturnType;

        return [
            'name' => $method->getName(),
            'summary' => $this->overrides[$key] ?? $doc['summary'],
            'description' => $doc['description'],
            'static' => $method->isStatic(),
            'abstract' => $method->isAbstract() && !$reflection->isInterface(),
            'final' => $method->isFinal(),
            'params' => $params,
            'returnType' => $displayReturnType,
            'nativeReturnType' => $nativeReturnType,
            'returnDescription' => $returnDoc['description'] ?? '',
            'throws' => $doc['throws'],
            'deprecated' => $doc['deprecated'],
            'line' => (int) $method->getStartLine(),
        ];
    }

    /**
     * @return array<string, true>
     */
    private function externalTraitPropertyNames(ReflectionClass $reflection): array
    {
        $names = [];

        foreach ($reflection->getTraits() as $trait) {
            $file = $trait->getFileName();

            if ($file === false || $this->isUnderSourceRoot($file)) {
                continue;
            }

            foreach ($trait->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
                $names[$property->getName()] = true;
            }
        }

        return $names;
    }

    private function isMethodDefinedInPackage(ReflectionMethod $method): bool
    {
        $file = $method->getFileName();

        return $file !== false && $this->isUnderSourceRoot($file);
    }

    private function isUnderSourceRoot(string $file): bool
    {
        $root = rtrim($this->normalizePath($this->root), '/') . '/';
        $sourceRoot = trim(str_replace('\\', '/', $this->sourceRoot), '/');
        $normalized = $this->normalizePath($file);

        return str_starts_with($normalized, $root . $sourceRoot . '/');
    }

    /**
     * @param  array<int, string>  $values
     * @return array<int, string>
     */
    private function sorted(array $values): array
    {
        sort($values);

        return array_values($values);
    }

    public static function formatValue(mixed $value): string
    {
        if (is_null($value)) {
            return 'null';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_int($value) || is_float($value)) {
            return var_export($value, true);
        }

        if (is_string($value)) {
            return var_export($value, true);
        }

        if (is_array($value)) {
            if ($value === []) {
                return '[]';
            }

            $parts = [];

            foreach ($value as $key => $item) {
                $prefix = is_int($key) ? '' : self::formatValue($key) . ' => ';
                $parts[] = $prefix . self::formatValue($item);
            }

            return '[' . implode(', ', $parts) . ']';
        }

        if (is_object($value)) {
            return get_class($value) . '::class';
        }

        return (string) $value;
    }
}
