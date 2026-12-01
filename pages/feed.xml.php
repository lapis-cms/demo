<?php
/**
 * /feed.xml: a route file: no template, the file returns a function.
 * It needs no page record and stays out of the page cache and the sitemap.
 */

use Lapis\Routing\Get;
use Tempest\Http\Responses\Ok;

return #[Get] function ($cms, $site) {
    $e = static fn (string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $items = '';

    foreach ($cms->pages(under: 'journal', type: 'post', limit: 20) as $post) {
        $items .= '<item><title>' . $e($post->title) . '</title><link>' . $e($post->url()) . '</link>'
            . '<description>' . $e($post->text('lead', 300) ?: $post->description) . '</description>'
            . '<pubDate>' . gmdate(DATE_RSS, (int) strtotime(($post->publishedAt ?? 'now') . ' UTC')) . '</pubDate></item>';
    }

    return new Ok('<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel><title>' . $e((string) $site->site_name) . ' – journal</title>'
        . '<link>/journal</link><description>' . $e((string) $site->site_description) . '</description>' . $items . '</channel></rss>')
        ->addHeader('Content-Type', 'application/rss+xml; charset=utf-8');
};
