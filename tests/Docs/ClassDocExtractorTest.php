<?php

use LakM\Commenter\Docs\ClassDocExtractor;
use LakM\Commenter\Tests\Docs\Support\DocsTestSupport;

function docsExtractor(array $overrides = [], array $exclude = []): ClassDocExtractor
{
    return new ClassDocExtractor(
        root: DocsTestSupport::root(),
        namespacePrefix: 'LakM\\Commenter\\',
        sourceRoot: 'src',
        exclude: $exclude,
        overrides: $overrides,
    );
}

it('extracts builders deterministically with declaration-ordered methods and magic methods', function () {
    $classes = docsExtractor()->extractSources(['src/Builders']);

    expect(array_column($classes, 'fqcn'))->toBe([
        'LakM\\Commenter\\Builders\\MessageBuilder',
        'LakM\\Commenter\\Builders\\ReactionBuilder',
    ]);

    $messageBuilder = $classes[0];

    expect($messageBuilder['kind'])->toBe('class')
        ->and($messageBuilder['parent'])->toBe('Illuminate\\Database\\Eloquent\\Builder')
        ->and($messageBuilder['file'])->toBe('src/Builders/MessageBuilder.php')
        ->and(array_column($messageBuilder['methods'], 'name'))->toBe([
            'approved',
            'checkApproval',
            'withOwnerReactions',
            'currentUserFilter',
            'guest',
            'currentGuest',
            'currentUser',
            'isPinned',
        ])
        ->and(array_column($messageBuilder['magicMethods'], 'name'))->toBe([
            'whereApproved',
            'whereType',
        ]);

    $reactionBuilder = $classes[1];

    expect($reactionBuilder['magicMethods'])->toBe([
        [
            'name' => 'whereApproved',
            'returnType' => 'ReactionBuilder',
            'params' => 'bool $value',
            'static' => false,
            'description' => '',
        ],
        [
            'name' => 'whereType',
            'returnType' => 'ReactionBuilder',
            'params' => 'string $value',
            'static' => false,
            'description' => '',
        ],
        [
            'name' => 'query',
            'returnType' => 'ReactionBuilder',
            'params' => '',
            'static' => true,
            'description' => '',
        ],
        [
            'name' => 'newQuery',
            'returnType' => 'ReactionBuilder',
            'params' => '',
            'static' => true,
            'description' => '',
        ],
    ]);
});

it('deduplicates and sorts classes and applies overrides', function () {
    $classes = docsExtractor([
        'LakM\\Commenter\\Enums\\Sort' => 'Enum override summary.',
        'LakM\\Commenter\\Enums\\Sort::TOP' => 'Top override.',
        'LakM\\Commenter\\Enums\\Sort::LATEST' => 'Latest override.',
    ])->extractSources([
        'src/Enums/Sort.php',
        'src/Enums/Sort.php',
        'src/Data',
    ]);

    expect(array_column($classes, 'fqcn'))->toBe([
        'LakM\\Commenter\\Data\\GuestData',
        'LakM\\Commenter\\Data\\MessageData',
        'LakM\\Commenter\\Data\\UserData',
        'LakM\\Commenter\\Enums\\Sort',
    ]);

    $sort = $classes[3];

    expect($sort['kind'])->toBe('backed enum')
        ->and($sort['summary'])->toBe('Enum override summary.')
        ->and($sort['properties'])->toBe([])
        ->and($sort['enumCases'])->toBe([
            ['name' => 'TOP', 'value' => "'top'", 'description' => 'Top override.'],
            ['name' => 'LATEST', 'value' => "'latest'", 'description' => 'Latest override.'],
            ['name' => 'OLDEST', 'value' => "'oldest'", 'description' => ''],
            ['name' => 'REPLIES', 'value' => "'replies'", 'description' => ''],
        ]);
});

it('extracts promoted properties, ctor param docs, and public property descriptions', function () {
    $classes = docsExtractor([
        'LakM\\Commenter\\Data\\MessageData' => 'Data override.',
        'LakM\\Commenter\\Data\\MessageData::$text' => 'Text override.',
        'LakM\\Commenter\\Data\\MessageData::fromArray' => 'Method override.',
    ])->extractSources(['src/Data/MessageData.php']);

    $data = $classes[0];

    expect($data['kind'])->toBe('final class')
        ->and($data['summary'])->toBe('Data override.')
        ->and(array_column($data['properties'], 'name'))->toBe([
            'email',
            'ip_address',
            'name',
            'text',
        ])
        ->and($data['properties'][3])->toMatchArray([
            'name' => 'text',
            'type' => 'string',
            'nativeType' => 'string',
            'default' => null,
            'description' => 'Text override.',
            'readonly' => false,
            'static' => false,
            'promoted' => true,
        ])
        ->and($data['methods'][0])->toMatchArray([
            'name' => 'fromArray',
            'summary' => 'Method override.',
            'static' => true,
        ]);
});

it('skips methods and properties imported from vendor traits', function () {
    $classes = docsExtractor()->extractSources(['src/Events/Comment/CommentCreated.php']);
    $event = $classes[0];

    expect($event['methods'])->toBe([])
        ->and(array_column($event['properties'], 'name'))->toBe(['model'])
        ->and($event['traits'])->toBe([
            'Illuminate\\Broadcasting\\InteractsWithSockets',
            'Illuminate\\Foundation\\Events\\Dispatchable',
            'Illuminate\\Queue\\SerializesModels',
        ]);
});

it('keeps package trait methods on models while skipping vendor trait members', function () {
    $classes = docsExtractor()->extractSources(['src/Models/Comment.php']);
    $comment = $classes[0];

    expect($comment['methods'])->not->toContain('dispatch')
        ->and(array_column($comment['methods'], 'name'))->toContain('ownerName')
        ->and(array_column($comment['methods'], 'name'))->toContain('ownerPhotoUrl')
        ->and(array_column($comment['methods'], 'name'))->not->toContain('restoreModel');
});

it('extracts interface contracts with abstract declarations', function () {
    $classes = docsExtractor()->extractSources(['src/Contracts/CommentableContract.php']);
    $contract = $classes[0];

    expect($contract['kind'])->toBe('interface')
        ->and(array_column($contract['methods'], 'name'))->toHaveCount(16)
        ->and($contract['methods'][0])->toMatchArray([
            'name' => 'comments',
            'static' => false,
            'abstract' => false,
            'nativeReturnType' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
        ]);
});

it('supports excluding classes from a source path', function () {
    $classes = docsExtractor(exclude: [
        'LakM\\Commenter\\Policies\\Concerns\\CanManipulate',
    ])->extractSources(['src/Policies']);

    expect(array_column($classes, 'fqcn'))->toBe([
        'LakM\\Commenter\\Policies\\CommentPolicy',
        'LakM\\Commenter\\Policies\\PinMessagePolicy',
        'LakM\\Commenter\\Policies\\ReplyPolicy',
    ]);
});

it('lists source files and throws for missing source paths', function () {
    $extractor = docsExtractor();

    expect($extractor->filesForSources(['src/Enums']))
        ->toHaveCount(1)
        ->and($extractor->filesForSources(['src/Enums'])[0])->toEndWith('src/Enums/Sort.php');

    expect(fn () => $extractor->extractSources(['src/DoesNotExist']))
        ->toThrow(RuntimeException::class, 'Docs source path not found');
});
