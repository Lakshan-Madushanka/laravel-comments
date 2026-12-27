<?php

use LakM\Commenter\Docs\MarkdownRenderer;

function docsRendererPage(string $key = 'actions'): array
{
    return [
        'title' => $key === 'README' ? 'Backend Overview' : 'Actions "API"',
        'description' => $key === 'README' ? 'Backend docs.' : 'Actions description.',
    ];
}

it('renders frontmatter, title, intro, and API reference in a stable order', function () {
    $class = [
        'fqcn' => 'LakM\\Commenter\\Demo',
        'name' => 'Demo',
        'kind' => 'final class',
        'abstract' => false,
        'final' => true,
        'readonly' => false,
        'summary' => 'Demo class summary.',
        'description' => "Demo description.\n\nSecond paragraph.",
        'file' => 'src/Demo.php',
        'parent' => 'Illuminate\\Database\\Eloquent\\Model',
        'interfaces' => ['Countable'],
        'traits' => ['SomeTrait'],
        'properties' => [
            [
                'name' => 'count',
                'type' => 'int',
                'nativeType' => 'int',
                'default' => '1',
                'description' => 'Item count.',
                'readonly' => true,
                'static' => true,
                'promoted' => false,
            ],
        ],
        'constants' => [
            [
                'name' => 'NAME',
                'value' => "'demo'",
                'description' => 'Constant description.',
            ],
        ],
        'enumCases' => [
            [
                'name' => 'ACTIVE',
                'value' => "'active'",
                'description' => 'Active case.',
            ],
        ],
        'magicProperties' => [
            [
                'name' => 'text',
                'type' => 'string',
                'description' => 'Message text.',
                'readonly' => false,
            ],
        ],
        'magicMethods' => [
            [
                'name' => 'query',
                'returnType' => 'Builder',
                'params' => '',
                'static' => true,
                'description' => 'Build a query.',
            ],
        ],
        'methods' => [
            [
                'name' => 'doWork',
                'summary' => 'Does work.',
                'description' => "Detailed description.\nOn two lines.",
                'static' => true,
                'abstract' => false,
                'final' => false,
                'params' => [
                    [
                        'name' => 'firstParameter',
                        'type' => 'string',
                        'nativeType' => 'string',
                        'default' => null,
                        'description' => 'First value.',
                        'byRef' => false,
                        'variadic' => false,
                    ],
                    [
                        'name' => 'secondParameter',
                        'type' => '?int',
                        'nativeType' => '?int',
                        'default' => 'null',
                        'description' => 'Second value.',
                        'byRef' => false,
                        'variadic' => false,
                    ],
                    [
                        'name' => 'rest',
                        'type' => 'string',
                        'nativeType' => 'string',
                        'default' => null,
                        'description' => '',
                        'byRef' => false,
                        'variadic' => true,
                    ],
                ],
                'returnType' => 'bool',
                'nativeReturnType' => 'bool',
                'returnDescription' => 'True on success.',
                'throws' => [
                    [
                        'type' => '\\RuntimeException',
                        'description' => 'When it fails.',
                    ],
                ],
                'deprecated' => 'Use newWork().',
                'line' => 10,
            ],
        ],
    ];

    $renderer = new MarkdownRenderer();
    $allPages = [
        'README' => ['title' => 'Backend Overview', 'description' => 'Backend docs.'],
        'actions' => ['title' => 'Actions', 'description' => 'Actions description.'],
    ];

    $out = $renderer->renderPage(
        'actions',
        docsRendererPage('actions'),
        "Intro paragraph.\n\n- Bullet",
        [$class],
        $allPages,
    );

    $expectedStart = <<<'MD'
---
description: "Actions description."
---

# Actions "API"

Intro paragraph.

- Bullet

## API Reference

### `LakM\Commenter\Demo`

Demo class summary.

Demo description.

Second paragraph.

- **Kind:** final class
- **Source:** `src/Demo.php`
- **Extends:** `Illuminate\Database\Eloquent\Model`
- **Implements:** `Countable`
- **Uses traits:** `SomeTrait`

#### Properties

| Property | Type | Default | Description |
| --- | --- | --- | --- |
| `static readonly $count` | `int` | `1` | Item count. |

#### Constants

| Constant | Value | Description |
| --- | --- | --- |
| `NAME` | `'demo'` | Constant description. |

#### Cases

| Case | Value | Description |
| --- | --- | --- |
| `ACTIVE` | `'active'` | Active case. |

#### `LakM\Commenter\Demo::doWork()`

MD;

    expect($out)->toStartWith($expectedStart)
        ->and($out)->toContain("```php\npublic static function doWork(\n    string \$firstParameter,\n    ?int \$secondParameter = null,\n    string ...\$rest,\n): bool\n```")
        ->and($out)->toContain('**Parameters**')
        ->and($out)->toContain('| `$firstParameter` | `string` | — | First value. |')
        ->and($out)->toContain('| `$secondParameter` | `?int` | `null` | Second value. |')
        ->and($out)->toContain('| `$rest` | `string` | — | — |')
        ->and($out)->toContain('**Returns:** `bool` — True on success.')
        ->and($out)->toContain("**Throws:**\n\n- `\\RuntimeException` — When it fails.")
        ->and($out)->toContain('**Deprecated:** Use newWork().')
        ->and($out)->toContain("#### Magic Properties\n\n| Property | Type | Description |\n| --- | --- | --- |\n| `\$text` | `string` | Message text. |")
        ->and($out)->toContain("#### Magic Methods\n\n- `static Builder query()` — Build a query.")
        ->and($out)->not->toContain("\r")
        ->and($out)->toEndWith("\n");

    expect(substr_count($out, "\n\n\n"))->toBe(0);
});

it('renders an inline signature for short methods and omits empty sections', function () {
    $class = [
        'fqcn' => 'LakM\\Commenter\\Short',
        'kind' => 'class',
        'summary' => '',
        'description' => '',
        'file' => 'src/Short.php',
        'parent' => null,
        'interfaces' => [],
        'traits' => [],
        'properties' => [],
        'constants' => [],
        'enumCases' => [],
        'magicProperties' => [],
        'magicMethods' => [],
        'methods' => [
            [
                'name' => 'run',
                'summary' => '',
                'description' => '',
                'static' => false,
                'abstract' => true,
                'final' => false,
                'params' => [],
                'returnType' => '',
                'nativeReturnType' => '',
                'returnDescription' => '',
                'throws' => [],
                'deprecated' => null,
                'line' => 1,
            ],
        ],
    ];

    $out = (new MarkdownRenderer())->renderPage(
        'utilities',
        docsRendererPage('utilities'),
        '',
        [$class],
        [],
    );

    expect($out)->toContain("#### `LakM\\Commenter\\Short::run()`\n\n```php\npublic abstract function run()\n```")
        ->and($out)->not->toContain('#### Properties')
        ->and($out)->not->toContain('**Parameters**')
        ->and($out)->not->toContain('**Returns:**')
        ->and($out)->not->toContain('#### Magic');
});

it('renders the area index only for the README page', function () {
    $renderer = new MarkdownRenderer();
    $allPages = [
        'README' => ['title' => 'Backend Overview', 'description' => 'Backend docs.'],
        'actions' => ['title' => 'Actions', 'description' => 'Action | docs'],
        'models' => ['title' => 'Models', 'description' => ''],
    ];

    $readme = $renderer->renderPage('README', docsRendererPage('README'), 'Overview intro.', [], $allPages);
    $actions = $renderer->renderPage('actions', docsRendererPage('actions'), 'Intro.', [], $allPages);

    expect($readme)->toContain("# Backend Overview")
        ->and($readme)->toContain("## Backend areas\n\n| Area | What it covers |\n| --- | --- |")
        ->and($readme)->toContain('| [Actions](actions.md) | Action \\| docs |')
        ->and($readme)->toContain('| [Models](models.md) | — |')
        ->and($readme)->not->toContain('[Backend Overview](README.md)')
        ->and($actions)->not->toContain('## Backend areas')
        ->and(MarkdownRenderer::pageFileName('README'))->toBe('README.md')
        ->and(MarkdownRenderer::pageFileName('data-enums'))->toBe('data-enums.md');
});

it('escapes frontmatter quotes and backslashes', function () {
    $renderer = new MarkdownRenderer();

    $out = $renderer->renderPage(
        'custom',
        ['title' => 'Custom', 'description' => 'Path C:\\docs "quoted"'],
        '',
        [],
        [],
    );

    expect($out)->toStartWith("---\ndescription: \"Path C:\\\\docs \\\"quoted\\\"\"\n---\n\n# Custom\n");
});
