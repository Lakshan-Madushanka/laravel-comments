<?php

use LakM\Commenter\Docs\DocblockParser;

it('parses summaries, descriptions, params, returns, throws, and magic tags', function () {
    $doc = <<<'DOC'
/**
 * Short summary.
 *
 * Longer description
 * across lines.
 *
 * @param Model&CommentableContract $model The related model
 * @param array<string, int> $options Options list
 * @param $untyped Raw value
 * @return LengthAwarePaginator|Collection Result set
 * @throws \RuntimeException When something fails
 * @deprecated Use the new method
 * @property string $text The message body
 * @property-read bool $is_pinned Whether pinned
 * @method static MessageBuilder<Comment> query()
 * @method Builder addScore(string $name = 'x') Compute score
 * @var callable|null $using
 */
DOC;

    $parsed = DocblockParser::parse($doc);

    expect($parsed['summary'])->toBe('Short summary.')
        ->and($parsed['description'])->toBe("Longer description\nacross lines.")
        ->and($parsed['params'])->toBe([
            [
                'type' => 'Model&CommentableContract',
                'name' => 'model',
                'description' => 'The related model',
            ],
            [
                'type' => 'array<string, int>',
                'name' => 'options',
                'description' => 'Options list',
            ],
            [
                'type' => '',
                'name' => 'untyped',
                'description' => 'Raw value',
            ],
        ])
        ->and($parsed['returns'])->toBe([
            [
                'type' => 'LengthAwarePaginator|Collection',
                'description' => 'Result set',
            ],
        ])
        ->and($parsed['throws'])->toBe([
            [
                'type' => '\RuntimeException',
                'description' => 'When something fails',
            ],
        ])
        ->and($parsed['deprecated'])->toBe('Use the new method')
        ->and($parsed['properties'])->toBe([
            [
                'name' => 'text',
                'type' => 'string',
                'description' => 'The message body',
                'readonly' => false,
            ],
            [
                'name' => 'is_pinned',
                'type' => 'bool',
                'description' => 'Whether pinned',
                'readonly' => true,
            ],
        ])
        ->and($parsed['methods'])->toBe([
            [
                'name' => 'query',
                'returnType' => 'MessageBuilder<Comment>',
                'params' => '',
                'static' => true,
                'description' => '',
            ],
            [
                'name' => 'addScore',
                'returnType' => 'Builder',
                'params' => "string \$name = 'x'",
                'static' => false,
                'description' => 'Compute score',
            ],
        ])
        ->and($parsed['vars'])->toBe([
            [
                'type' => 'callable|null',
                'name' => 'using',
                'description' => '',
            ],
        ]);
});

it('returns an empty structure for missing or empty docblocks', function () {
    $empty = [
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

    expect(DocblockParser::parse(false))->toBe($empty)
        ->and(DocblockParser::parse('/** */'))->toBe($empty);
});

it('handles docblocks with only text and no tags', function () {
    $parsed = DocblockParser::parse(<<<'DOC'
/**
 * Creates a comment.
 */
DOC);

    expect($parsed['summary'])->toBe('Creates a comment.')
        ->and($parsed['description'])->toBe('')
        ->and($parsed['params'])->toBe([])
        ->and($parsed['returns'])->toBe([]);
});

it('ignores malformed method tags and preserves nested parentheses', function () {
    $parsed = DocblockParser::parse(<<<'DOC'
/**
 * @method
 * @method static withDescription(string $value = "a (b)") Description text
 */
DOC);

    expect($parsed['methods'])->toBe([
        [
            'name' => 'withDescription',
            'returnType' => '',
            'params' => 'string $value = "a (b)"',
            'static' => true,
            'description' => 'Description text',
        ],
    ]);
});
