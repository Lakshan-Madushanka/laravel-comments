<?php

namespace LakM\Commenter;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class Purifier
{
    private static ?HtmlSanitizer $sanitizer = null;

    /**
     * @param  mixed  $value
     * @return mixed
     */
    public static function clean(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(static fn ($item) => self::clean($item), $value);
        }

        if (!is_string($value)) {
            return $value;
        }

        return self::sanitize($value);
    }

    private static function sanitize(string $value): string
    {
        if (trim($value) === '') {
            return '';
        }

        $sanitized = self::sanitizer()->sanitize($value);

        if ($sanitized === '' || self::containsBlockElement($sanitized)) {
            return $sanitized;
        }

        return '<p>' . $sanitized . '</p>';
    }

    private static function sanitizer(): HtmlSanitizer
    {
        if (self::$sanitizer !== null) {
            return self::$sanitizer;
        }

        $config = (new HtmlSanitizerConfig())
            ->allowElement('div')
            ->allowElement('b')
            ->allowElement('strong')
            ->allowElement('i')
            ->allowElement('em')
            ->allowElement('u')
            ->allowElement('a', ['href', 'title', 'target'])
            ->allowElement('ul')
            ->allowElement('ol')
            ->allowElement('li')
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('span')
            ->allowElement('img', ['src', 'alt', 'width', 'height', 'title'])
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeMedias()
            ->withMaxInputLength(-1);

        return self::$sanitizer = new HtmlSanitizer($config);
    }

    private static function containsBlockElement(string $value): bool
    {
        return preg_match('/<\s*(?:address|article|aside|blockquote|div|dl|fieldset|figcaption|figure|footer|form|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|table|ul)\b/i', $value) === 1;
    }
}
