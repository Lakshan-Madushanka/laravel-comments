<?php

namespace LakM\Commenter\Docs;

final class MarkdownRenderer
{
    /**
     * @param  array<string, mixed>  $page
     * @param  array<int, array<string, mixed>>  $classes
     * @param  array<string, array<string, mixed>>  $allPages
     */
    public function renderPage(string $key, array $page, string $intro, array $classes, array $allPages): string
    {
        $title = (string) ($page['title'] ?? $key);
        $description = (string) ($page['description'] ?? '');
        $out = [];

        if ($description !== '') {
            $out[] = '---';
            $out[] = 'description: "' . $this->escapeFrontmatter($description) . '"';
            $out[] = '---';
            $out[] = '';
        }

        $out[] = '# ' . $this->escapeHeading($title);
        $out[] = '';

        $intro = trim($intro);

        if ($intro !== '') {
            $out[] = $intro;
            $out[] = '';
        }

        if ($key === 'README') {
            $modules = $this->renderModules($allPages);

            if ($modules !== '') {
                $out[] = $modules;
                $out[] = '';
            }
        }

        if ($classes !== []) {
            $out[] = '## API Reference';
            $out[] = '';

            foreach ($classes as $class) {
                $out[] = $this->renderClass($class);
                $out[] = '';
            }
        }

        $content = implode("\n", $out);
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $content = preg_replace("/\n{3,}/", "\n\n", $content) ?? $content;

        return rtrim($content) . "\n";
    }

    public static function pageFileName(string $key): string
    {
        return $key === 'README' ? 'README.md' : $key . '.md';
    }

    /**
     * @param  array<string, array<string, mixed>>  $allPages
     */
    private function renderModules(array $allPages): string
    {
        $rows = [];

        foreach ($allPages as $key => $page) {
            if ($key === 'README') {
                continue;
            }

            $title = (string) ($page['title'] ?? $key);
            $description = $this->escapeCell((string) ($page['description'] ?? ''));
            $rows[] = '| [' . $title . '](' . self::pageFileName($key) . ') | ' . ($description !== '' ? $description : '—') . ' |';
        }

        if ($rows === []) {
            return '';
        }

        return implode("\n", [
            '## Backend areas',
            '',
            '| Area | What it covers |',
            '| --- | --- |',
            ...$rows,
        ]);
    }

    /**
     * @param  array<string, mixed>  $class
     */
    private function renderClass(array $class): string
    {
        $out = [];
        $out[] = '### ' . $this->inlineCode($class['fqcn']);
        $out[] = '';

        if ($class['summary'] !== '') {
            $out[] = (string) $class['summary'];
            $out[] = '';
        }

        if ($class['description'] !== '') {
            $out[] = (string) $class['description'];
            $out[] = '';
        }

        $meta = [];
        $meta[] = '- **Kind:** ' . $class['kind'];
        $meta[] = '- **Source:** ' . $this->inlineCode($class['file']);

        if ($class['parent'] !== null) {
            $meta[] = '- **Extends:** ' . $this->inlineCode($class['parent']);
        }

        if ($class['interfaces'] !== []) {
            $meta[] = '- **Implements:** ' . implode(', ', array_map(fn (string $i): string => $this->inlineCode($i), $class['interfaces']));
        }

        if ($class['traits'] !== []) {
            $meta[] = '- **Uses traits:** ' . implode(', ', array_map(fn (string $t): string => $this->inlineCode($t), $class['traits']));
        }

        $out = array_merge($out, $meta);
        $out[] = '';

        if ($class['properties'] !== []) {
            $out[] = '#### Properties';
            $out[] = '';
            $out[] = '| Property | Type | Default | Description |';
            $out[] = '| --- | --- | --- | --- |';

            foreach ($class['properties'] as $property) {
                $prefix = ($property['static'] ? 'static ' : '') . ($property['readonly'] ? 'readonly ' : '');
                $name = $this->inlineCode($prefix . '$' . $property['name']);
                $type = $property['type'] !== '' ? $this->inlineCode($property['type']) : '—';
                $default = $property['default'] !== null ? $this->inlineCode($property['default']) : '—';
                $description = $this->escapeCell($property['description']);
                $out[] = '| ' . $name . ' | ' . $type . ' | ' . $default . ' | ' . $description . ' |';
            }

            $out[] = '';
        }

        if ($class['constants'] !== []) {
            $out[] = '#### Constants';
            $out[] = '';
            $out[] = '| Constant | Value | Description |';
            $out[] = '| --- | --- | --- |';

            foreach ($class['constants'] as $constant) {
                $out[] = '| ' . $this->inlineCode($constant['name'])
                    . ' | ' . $this->inlineCode($constant['value'])
                    . ' | ' . $this->escapeCell($constant['description']) . ' |';
            }

            $out[] = '';
        }

        if ($class['enumCases'] !== []) {
            $out[] = '#### Cases';
            $out[] = '';
            $out[] = '| Case | Value | Description |';
            $out[] = '| --- | --- | --- |';

            foreach ($class['enumCases'] as $case) {
                $value = $case['value'] !== null ? $this->inlineCode($case['value']) : '—';
                $out[] = '| ' . $this->inlineCode($case['name'])
                    . ' | ' . $value
                    . ' | ' . $this->escapeCell($case['description']) . ' |';
            }

            $out[] = '';
        }

        if ($class['methods'] !== []) {
            foreach ($class['methods'] as $method) {
                $out[] = $this->renderMethod($class['fqcn'], $method);
                $out[] = '';
            }
        }

        if ($class['magicProperties'] !== []) {
            $out[] = '#### Magic Properties';
            $out[] = '';
            $out[] = '| Property | Type | Description |';
            $out[] = '| --- | --- | --- |';

            foreach ($class['magicProperties'] as $property) {
                $type = $property['type'] !== '' ? $this->inlineCode($property['type']) : '—';
                $out[] = '| ' . $this->inlineCode('$' . $property['name'])
                    . ' | ' . $type
                    . ' | ' . $this->escapeCell($property['description']) . ' |';
            }

            $out[] = '';
        }

        if ($class['magicMethods'] !== []) {
            $out[] = '#### Magic Methods';
            $out[] = '';

            foreach ($class['magicMethods'] as $method) {
                $signature = ($method['static'] ? 'static ' : '')
                    . ($method['returnType'] !== '' ? $method['returnType'] . ' ' : '')
                    . $method['name'] . '(' . $method['params'] . ')';
                $line = '- ' . $this->inlineCode($signature);

                if ($method['description'] !== '') {
                    $line .= ' — ' . $method['description'];
                }

                $out[] = $line;
            }

            $out[] = '';
        }

        return rtrim(implode("\n", $out));
    }

    /**
     * @param  array<string, mixed>  $method
     */
    private function renderMethod(string $className, array $method): string
    {
        $out = [];
        $out[] = '#### ' . $this->inlineCode($className . '::' . $method['name'] . '()');
        $out[] = '';
        $out[] = '```php';
        $out[] = $this->renderSignature($method);
        $out[] = '```';
        $out[] = '';

        if ($method['summary'] !== '') {
            $out[] = (string) $method['summary'];
            $out[] = '';
        }

        if ($method['description'] !== '') {
            $out[] = (string) $method['description'];
            $out[] = '';
        }

        if ($method['deprecated'] !== null) {
            $out[] = '**Deprecated:** ' . $method['deprecated'];
            $out[] = '';
        }

        if ($method['params'] !== []) {
            $out[] = '**Parameters**';
            $out[] = '';
            $out[] = '| Parameter | Type | Default | Description |';
            $out[] = '| --- | --- | --- | --- |';

            foreach ($method['params'] as $param) {
                $type = $param['type'] !== '' ? $this->inlineCode($param['type']) : '—';
                $default = $param['default'] !== null ? $this->inlineCode($param['default']) : '—';
                $out[] = '| ' . $this->inlineCode('$' . $param['name'])
                    . ' | ' . $type
                    . ' | ' . $default
                    . ' | ' . $this->escapeCell($param['description']) . ' |';
            }

            $out[] = '';
        }

        if ($method['returnType'] !== '' || $method['returnDescription'] !== '') {
            $line = '**Returns:**';

            if ($method['returnType'] !== '') {
                $line .= ' ' . $this->inlineCode($method['returnType']);
            }

            if ($method['returnDescription'] !== '') {
                $line .= ' — ' . $method['returnDescription'];
            }

            $out[] = $line;
            $out[] = '';
        }

        if ($method['throws'] !== []) {
            $out[] = '**Throws:**';
            $out[] = '';

            foreach ($method['throws'] as $throw) {
                $line = '- ' . $this->inlineCode($throw['type']);

                if ($throw['description'] !== '') {
                    $line .= ' — ' . $throw['description'];
                }

                $out[] = $line;
            }

            $out[] = '';
        }

        return rtrim(implode("\n", $out));
    }

    /**
     * @param  array<string, mixed>  $method
     */
    private function renderSignature(array $method): string
    {
        $modifiers = ['public'];

        if ($method['abstract']) {
            $modifiers[] = 'abstract';
        }

        if ($method['final']) {
            $modifiers[] = 'final';
        }

        if ($method['static']) {
            $modifiers[] = 'static';
        }

        $params = array_map(function (array $param): string {
            $signature = '';

            if ($param['nativeType'] !== '') {
                $signature .= $param['nativeType'] . ' ';
            }

            if ($param['byRef']) {
                $signature .= '&';
            }

            if ($param['variadic']) {
                $signature .= '...';
            }

            $signature .= '$' . $param['name'];

            if ($param['default'] !== null) {
                $signature .= ' = ' . $param['default'];
            }

            return $signature;
        }, $method['params']);

        $prefix = implode(' ', $modifiers) . ' function ' . $method['name'];
        $return = $method['nativeReturnType'] !== '' ? ': ' . $method['nativeReturnType'] : '';
        $inline = $prefix . '(' . implode(', ', $params) . ')' . $return;

        if ($params === [] || strlen($inline) <= 100) {
            return $inline;
        }

        return $prefix . "(\n    " . implode(",\n    ", $params) . ",\n)" . $return;
    }

    private function inlineCode(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (!str_contains($value, '`')) {
            return '`' . $value . '`';
        }

        return '`` ' . $value . ' ``';
    }

    private function escapeCell(string $value): string
    {
        $value = trim(str_replace(["\r\n", "\r", "\n"], ' ', $value));
        $value = str_replace('|', '\\|', $value);

        return $value !== '' ? $value : '—';
    }

    private function escapeFrontmatter(string $value): string
    {
        return str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    }

    private function escapeHeading(string $value): string
    {
        return trim($value);
    }
}
