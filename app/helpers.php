<?php

use Illuminate\Support\HtmlString;

if (! function_exists('two_tone')) {
    /**
     * Heading helper: highlights the last $words words of a title in a second colour,
     * e.g. "Service Overview" -> Service <span class="text-seba-green">Overview</span>.
     * With $break, the highlighted part starts on its own line, e.g. for two-line hero titles.
     */
    function two_tone(?string $text, int $words = 1, string $class = 'text-seba-green', bool $break = false): HtmlString
    {
        $parts = preg_split('/\s+/', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) <= $words) {
            return new HtmlString('<span class="'.$class.'">'.e(implode(' ', $parts)).'</span>');
        }

        $head = e(implode(' ', array_slice($parts, 0, -$words)));
        $tail = e(implode(' ', array_slice($parts, -$words)));
        $sep = $break ? '<br />' : ' ';

        return new HtmlString($head.$sep.'<span class="'.$class.'">'.$tail.'</span>');
    }
}
