<?php

namespace LakM\Commenter\Docs;

final class DocblockParser
{
    /**
     * @return array{
     *     summary: string,
     *     description: string,
     *     params: array<int, array{type: string, name: string, description: string}>,
     *     returns: array<int, array{type: string, description: string}>,
     *     throws: array<int, array{type: string, description: string}>,
     *     deprecated: ?string,
     *     properties: array<int, array{name: string, type: string, description: string, readonly: bool}>,
     *     methods: array<int, array{name: string, returnType: string, params: string, static: bool, description: string}>,
     *     vars: array<int, array{type: string, name: string, description: string}>
     * }
     */
    public static function parse(string|false $docComment): array
    {
        $result = [
            'summary' => '',
            'description' => '',
            'params' => [],
            'returns' => [],
            'throws' => [],
            'deprecated' => null,
            'properties' => [],
            'methods' => [],
            'vars' => [],
        ];

        if ($docComment === false || trim($docComment) === '') {
            return $result;
        }

        $doc = preg_replace('/^\s*\/\*\*/', '', $docComment) ?? $docComment;
        $doc = preg_replace('/\*\/\s*$/', '', $doc) ?? $doc;

        $lines = preg_split('/\r\n|\r|\n/', $doc) ?: [];

        $textLines = [];
        $tags = [];
        $currentTag = null;

        foreach ($lines as $line) {
            $line = preg_replace('/^\s*\*\s?/', '', $line) ?? $line;
            $trimmed = trim($line);

            if (preg_match('/^@([A-Za-z][A-Za-z0-9-]*)\b\s*(.*)$/', $trimmed, $matches)) {
                if ($currentTag !== null) {
                    $tags[] = $currentTag;
                }

                $currentTag = [
                    'name' => strtolower($matches[1]),
                    'value' => trim($matches[2]),
                ];

                continue;
            }

            if ($currentTag !== null) {
                if ($trimmed !== '') {
                    $currentTag['value'] .= ($currentTag['value'] === '' ? '' : ' ') . $trimmed;
                }

                continue;
            }

            $textLines[] = $trimmed;
        }

        if ($currentTag !== null) {
            $tags[] = $currentTag;
        }

        $text = trim(implode("\n", $textLines));
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        if ($text !== '') {
            $parts = preg_split('/\n\s*\n/', $text, 2) ?: [$text];
            $result['summary'] = trim(preg_replace('/\s*\n\s*/', ' ', $parts[0]) ?? $parts[0]);
            $result['description'] = isset($parts[1]) ? trim($parts[1]) : '';
        }

        foreach ($tags as $tag) {
            $name = $tag['name'];
            $value = trim($tag['value']);

            if ($name === 'param') {
                [$type, $variable, $description] = self::parseTypeAndVariable($value);

                if ($variable !== null) {
                    $result['params'][] = [
                        'type' => $type,
                        'name' => $variable,
                        'description' => $description,
                    ];
                }
            } elseif ($name === 'return') {
                [$type, $description] = self::parseTypeAndDescription($value);

                if ($type !== '') {
                    $result['returns'][] = [
                        'type' => $type,
                        'description' => $description,
                    ];
                }
            } elseif ($name === 'throws' || $name === 'throw') {
                [$type, $description] = self::parseTypeAndDescription($value);

                if ($type !== '') {
                    $result['throws'][] = [
                        'type' => $type,
                        'description' => $description,
                    ];
                }
            } elseif ($name === 'deprecated') {
                $result['deprecated'] = $value !== '' ? $value : 'Deprecated.';
            } elseif ($name === 'property' || $name === 'property-read' || $name === 'property-write') {
                [$type, $variable, $description] = self::parseTypeAndVariable($value);

                if ($variable !== null) {
                    $result['properties'][] = [
                        'name' => $variable,
                        'type' => $type,
                        'description' => $description,
                        'readonly' => $name === 'property-read',
                    ];
                }
            } elseif ($name === 'method') {
                $method = self::parseMethod($value);

                if ($method !== null) {
                    $result['methods'][] = $method;
                }
            } elseif ($name === 'var') {
                [$type, $variable, $description] = self::parseTypeAndVariable($value);

                if ($variable === null) {
                    [$type, $description] = self::parseTypeAndDescription($value);
                    $variable = '';
                }

                if ($type !== '') {
                    $result['vars'][] = [
                        'type' => $type,
                        'name' => $variable,
                        'description' => $description,
                    ];
                }
            }
        }

        return $result;
    }

    /**
     * @return array{0: string, 1: ?string, 2: string}
     */
    private static function parseTypeAndVariable(string $value): array
    {
        $value = trim($value);

        if ($value === '') {
            return ['', null, ''];
        }

        if (str_starts_with($value, '$')) {
            if (preg_match('/^\$([A-Za-z_][A-Za-z0-9_]*)\s*(.*)$/s', $value, $matches)) {
                return ['', $matches[1], trim($matches[2])];
            }

            return ['', null, $value];
        }

        [$type, $rest] = self::splitType($value);

        if (preg_match('/^\$([A-Za-z_][A-Za-z0-9_]*)\s*(.*)$/s', $rest, $matches)) {
            return [$type, $matches[1], trim($matches[2])];
        }

        return [$type, null, $rest];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private static function parseTypeAndDescription(string $value): array
    {
        $value = trim($value);

        if ($value === '') {
            return ['', ''];
        }

        return self::splitType($value);
    }

    /**
     * Split the leading type expression from the rest of a docblock value.
     * Spaces inside generic/intersection/union type expressions are preserved.
     *
     * @return array{0: string, 1: string}
     */
    private static function splitType(string $value): array
    {
        $length = strlen($value);
        $depth = 0;

        for ($i = 0; $i < $length; $i++) {
            $char = $value[$i];

            if (str_contains('<({[', $char)) {
                $depth++;
            } elseif (str_contains('>)}]', $char)) {
                $depth = max(0, $depth - 1);
            } elseif (($char === ' ' || $char === "\t") && $depth === 0) {
                return [
                    substr($value, 0, $i),
                    ltrim(substr($value, $i)),
                ];
            }
        }

        return [$value, ''];
    }

    /**
     * @return array{name: string, returnType: string, params: string, static: bool, description: string}|null
     */
    private static function parseMethod(string $value): ?array
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $isStatic = false;

        if (preg_match('/^static\s+(.+)$/s', $value, $matches)) {
            $isStatic = true;
            $value = trim($matches[1]);
        }

        $open = strpos($value, '(');

        if ($open === false) {
            return null;
        }

        $close = self::matchingParenthesis($value, $open);

        if ($close === null) {
            return null;
        }

        $before = trim(substr($value, 0, $open));
        $params = trim(substr($value, $open + 1, $close - $open - 1));
        $description = trim(substr($value, $close + 1));

        if (!preg_match('/^(?:(.+?)\s+)?([A-Za-z_][A-Za-z0-9_]*)$/s', $before, $matches)) {
            return null;
        }

        return [
            'name' => $matches[2],
            'returnType' => trim($matches[1] ?? ''),
            'params' => $params,
            'static' => $isStatic,
            'description' => $description,
        ];
    }

    private static function matchingParenthesis(string $value, int $open): ?int
    {
        $length = strlen($value);
        $depth = 0;

        for ($i = $open; $i < $length; $i++) {
            if ($value[$i] === '(') {
                $depth++;
            } elseif ($value[$i] === ')') {
                $depth--;

                if ($depth === 0) {
                    return $i;
                }
            }
        }

        return null;
    }
}
