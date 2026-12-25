<?php

namespace App\Learning;

use Illuminate\Support\Str;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;

/**
 * Turns a section of a lesson from Markdown into HTML. Raw HTML is removed, and
 * so are links that would run a script.
 */
class LessonText
{
    /**
     * The addresses a section links to, in the order they appear.
     *
     * @return list<string>
     */
    public static function links(string $markdown): array
    {
        preg_match_all('#\]\(\s*(https?://[^)\s]+)#', $markdown, $matches);

        return $matches[1];
    }

    public static function html(string $markdown): string
    {
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            // Links to other sites open in a new tab, so the lesson stays open.
            'external_link' => [
                'internal_hosts' => array_filter([parse_url((string) config('app.url'), PHP_URL_HOST)]),
                'open_in_new_window' => true,
                'noopener' => 'external',
                'noreferrer' => 'external',
            ],
        ], [new ExternalLinkExtension]);

        // Raw HTML is gone, so every tag left was written by the converter.
        $html = preg_replace('#(<a [^>]*target="_blank"[^>]*>.*?)</a>#s', '$1<span class="sr-only"> (opens in a new tab)</span></a>', $html);

        // Wide tables and long code lines scroll in their own box, which the
        // keyboard can reach.
        return str_replace(
            ['<table>', '</table>', '<pre>'],
            ['<div class="lesson-table" tabindex="0" role="region" aria-label="Table"><table>', '</table></div>', '<pre tabindex="0">'],
            $html,
        );
    }
}
