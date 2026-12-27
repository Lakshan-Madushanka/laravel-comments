<?php

namespace LakM\Commenter\Docs;

final class SummaryUpdater
{
    /**
     * Insert or replace the generated backend section in a GitBook SUMMARY.md file.
     *
     * @param  array<string, string>  $links  Title => relative URL
     */
    public static function update(string $existing, array $links, string $sectionTitle = 'Backend'): string
    {
        $existing = str_replace(["\r\n", "\r"], "\n", $existing);
        $sectionLines = [self::heading($sectionTitle), ''];

        foreach ($links as $title => $url) {
            $sectionLines[] = '* [' . $title . '](' . $url . ')';
        }

        $lines = rtrim($existing, "\n") === '' ? [] : explode("\n", rtrim($existing, "\n"));
        $start = null;
        $headingPattern = '/^##\s+' . preg_quote($sectionTitle, '/') . '\s*$/i';

        foreach ($lines as $index => $line) {
            if (preg_match($headingPattern, $line)) {
                $start = $index;
                break;
            }
        }

        if ($start !== null) {
            $end = count($lines);

            for ($i = $start + 1; $i < count($lines); $i++) {
                if (preg_match('/^#{1,2}\s+/', $lines[$i]) || preg_match('/^\*\*\*\s*$/', $lines[$i])) {
                    $end = $i;
                    break;
                }
            }

            $before = array_slice($lines, 0, $start);
            $after = array_slice($lines, $end);

            while ($before !== [] && end($before) === '') {
                array_pop($before);
            }

            while ($after !== [] && $after[0] === '') {
                array_shift($after);
            }

            $result = $before;

            if ($result !== []) {
                $result[] = '';
            }

            $result = array_merge($result, $sectionLines);

            if ($after !== []) {
                $result[] = '';
                $result = array_merge($result, $after);
            }

            return implode("\n", $result) . "\n";
        }

        $separatorIndex = null;

        foreach ($lines as $index => $line) {
            if (preg_match('/^\*\*\*\s*$/', $line)) {
                $separatorIndex = $index;
                break;
            }
        }

        if ($separatorIndex !== null) {
            $before = array_slice($lines, 0, $separatorIndex);
            $after = array_slice($lines, $separatorIndex);

            while ($before !== [] && end($before) === '') {
                array_pop($before);
            }

            $result = $before;

            if ($result !== []) {
                $result[] = '';
            }

            $result = array_merge($result, $sectionLines, [''], $after);

            return implode("\n", $result) . "\n";
        }

        while ($lines !== [] && end($lines) === '') {
            array_pop($lines);
        }

        $result = $lines;

        if ($result !== []) {
            $result[] = '';
        }

        $result = array_merge($result, $sectionLines);

        return implode("\n", $result) . "\n";
    }

    private static function heading(string $sectionTitle): string
    {
        return '## ' . $sectionTitle;
    }
}
