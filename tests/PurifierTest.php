<?php

use LakM\Commenter\Purifier;

it('wraps plain text in a paragraph', function () {
    expect(Purifier::clean('new comment'))->toBe('<p>new comment</p>');
});

it('keeps allowed html elements', function () {
    expect(Purifier::clean('<p>safe <strong>bold</strong></p>'))
        ->toBe('<p>safe <strong>bold</strong></p>');
});

it('removes disallowed elements and attributes', function () {
    $dirty = '<script>alert("xss")</script><p onclick="alert(1)">safe</p><img src="x" onerror="alert(1)">';

    expect(Purifier::clean($dirty))->toBe('<p>safe</p><img src="x" />');
});

it('removes javascript links', function () {
    expect(Purifier::clean('<a href="javascript:alert(1)">click</a>'))
        ->toBe('<p><a>click</a></p>');
});

it('cleans arrays recursively', function () {
    expect(Purifier::clean(['text' => 'new comment', 'name' => 'John Doe']))
        ->toBe([
            'text' => '<p>new comment</p>',
            'name' => '<p>John Doe</p>',
        ]);
});
