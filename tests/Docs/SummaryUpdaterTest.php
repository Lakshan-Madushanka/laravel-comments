<?php

use LakM\Commenter\Docs\SummaryUpdater;

function docsSummaryLinks(): array
{
    return [
        'Backend Overview' => 'backend/README.md',
        'Actions' => 'backend/actions.md',
    ];
}

it('appends a backend section to an existing summary', function () {
    $existing = "# Summary\n\n## Overview\n\n* [Introduction](README.md)\n";
    $updated = SummaryUpdater::update($existing, docsSummaryLinks());

    expect($updated)->toBe(
        "# Summary\n\n## Overview\n\n* [Introduction](README.md)\n\n## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n"
    );
});

it('creates a backend section when the file is empty or missing content', function () {
    $expected = "## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n";

    expect(SummaryUpdater::update('', docsSummaryLinks()))->toBe($expected)
        ->and(SummaryUpdater::update("\n\n", docsSummaryLinks()))->toBe($expected);
});

it('inserts before the separator when no backend section exists', function () {
    $existing = "# Summary\n\n## Overview\n\n* [Home](README.md)\n\n***\n\n## Roadmap\n\n* [Roadmap](roadmap.md)\n";
    $updated = SummaryUpdater::update($existing, docsSummaryLinks());

    expect($updated)->toBe(
        "# Summary\n\n## Overview\n\n* [Home](README.md)\n\n## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n\n***\n\n## Roadmap\n\n* [Roadmap](roadmap.md)\n"
    );

    expect(SummaryUpdater::update($updated, docsSummaryLinks()))->toBe($updated);
});

it('replaces only the existing backend section up to the next top-level heading', function () {
    $existing = <<<'MD'
# Summary

## Overview

* [Home](README.md)

## Backend

* [Old Page](backend/old.md)

## Configuration

* [Config](config.md)

***
MD;

    $updated = SummaryUpdater::update($existing, docsSummaryLinks());

    expect($updated)->toBe(
        "# Summary\n\n## Overview\n\n* [Home](README.md)\n\n## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n\n## Configuration\n\n* [Config](config.md)\n\n***\n"
    );

    expect(SummaryUpdater::update($updated, docsSummaryLinks()))->toBe($updated);
});

it('stops replacing at a separator and normalizes CRLF input', function () {
    $existing = "## overview\r\n\r\n* [Home](README.md)\r\n\r\n## Backend\r\n\r\n* [Old](backend/old.md)\r\n\r\n***\r\n\r\n## Roadmap\r\n";
    $updated = SummaryUpdater::update($existing, docsSummaryLinks());

    expect($updated)->not->toContain("\r")
        ->and($updated)->toContain("## Backend\n\n* [Backend Overview](backend/README.md)\n* [Actions](backend/actions.md)\n\n***\n\n## Roadmap\n")
        ->and($updated)->not->toContain('Old');
});

it('preserves content after the separator when replacing an existing backend section', function () {
    $existing = "# Summary\n\n## Backend\n\n* [Old](old.md)\n\n***\n\nFooter text\n";
    $updated = SummaryUpdater::update($existing, ['Actions' => 'backend/actions.md']);

    expect($updated)->toBe("# Summary\n\n## Backend\n\n* [Actions](backend/actions.md)\n\n***\n\nFooter text\n");
});

it('supports a custom section title', function () {
    $updated = SummaryUpdater::update('# Summary', ['Actions' => 'backend/actions.md'], 'API Reference');

    expect($updated)->toBe("# Summary\n\n## API Reference\n\n* [Actions](backend/actions.md)\n");
});
