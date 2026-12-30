<?php

namespace LakM\Commenter\Sanitizers;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

class QuillClassAttributeSanitizer implements AttributeSanitizerInterface
{
    private const array ALLOWED_CLASSES = [
        'link',
    ];

    private const array ALLOWED_PREFIXES = [
        'ql-',
        'hljs',
        'language-',
    ];

    public function getSupportedElements(): ?array
    {
        return null;
    }

    public function getSupportedAttributes(): ?array
    {
        return ['class'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        $classes = preg_split('/\s+/', trim($value)) ?: [];

        $classes = array_filter(
            $classes,
            static function (string $class): bool {
                if (in_array($class, self::ALLOWED_CLASSES, true)) {
                    return true;
                }

                foreach (self::ALLOWED_PREFIXES as $prefix) {
                    if (str_starts_with($class, $prefix)) {
                        return true;
                    }
                }

                return false;
            }
        );

        return $classes === [] ? null : implode(' ', $classes);
    }
}
