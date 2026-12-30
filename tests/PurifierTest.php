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

it('preserves quill code block markup', function () {
    $html = '<div class="ql-code-block-container" spellcheck="false">'
        . '<div class="ql-code-block" data-language="php">echo 1;</div>'
        . '</div>';

    expect(Purifier::clean($html))
        ->toBe('<div class="ql-code-block-container">'
            . '<div class="ql-code-block" data-language="php">echo 1;</div>'
            . '</div>');
});

it('preserves safe quill classes and removes other classes', function () {
    $html = '<p class="ql-align-center unsafe">Centered</p>'
        . '<span class="link evil">Mention</span>'
        . '<div class="evil">Text</div>';

    expect(Purifier::clean($html))
        ->toBe('<p class="ql-align-center">Centered</p>'
            . '<span class="link">Mention</span>'
            . '<div>Text</div>');
});

it('preserves allowed quill block elements', function () {
    $html = '<h1 class="ql-align-center">Heading</h1><blockquote><p>Quote</p></blockquote>';

    expect(Purifier::clean($html))
        ->toBe('<h1 class="ql-align-center">Heading</h1><blockquote><p>Quote</p></blockquote>');
});
