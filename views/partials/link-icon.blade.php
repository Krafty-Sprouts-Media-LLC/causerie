{{--
    The icon for a link to somewhere else: a network it knows, a feed, or a plain link. Takes $url, and $network where
    Teme names it, as on a menu item. Without the name, as for a writer's links, the address says which it is.

    @package causerie
    @since   0.2.0
--}}
@php
    $host = preg_replace('/^www\./', '', strtolower((string) parse_url((string) $url, PHP_URL_HOST)));
    $path = strtolower((string) parse_url((string) $url, PHP_URL_PATH));
    $icon = [
        'facebook' => 'facebook-logo',
        'github' => 'github-logo',
        'instagram' => 'instagram-logo',
        'linkedin' => 'linkedin-logo',
        'mastodon' => 'mastodon-logo',
        'pinterest' => 'pinterest-logo',
        'rss' => 'rss',
        'telegram' => 'telegram-logo',
        'threads' => 'threads-logo',
        'tiktok' => 'tiktok-logo',
        'whatsapp' => 'whatsapp-logo',
        'x' => 'x-logo',
        'youtube' => 'youtube-logo',
    ][$network ?? ''] ?? match (true) {
        str_ends_with($host, 'instagram.com') => 'instagram-logo',
        in_array($host, ['x.com', 'twitter.com'], true) => 'x-logo',
        str_contains($host, 'pinterest.') => 'pinterest-logo',
        str_ends_with($host, 'facebook.com') => 'facebook-logo',
        str_ends_with($host, 'linkedin.com') => 'linkedin-logo',
        in_array($host, ['t.me', 'telegram.me'], true) => 'telegram-logo',
        str_ends_with($host, 'reddit.com') => 'reddit-logo',
        str_ends_with($host, 'youtube.com') => 'youtube-logo',
        str_ends_with($host, 'tiktok.com') => 'tiktok-logo',
        str_ends_with($host, 'github.com') => 'github-logo',
        in_array($host, ['threads.net', 'threads.com'], true) => 'threads-logo',
        str_contains($path, 'feed') || str_contains($path, 'rss') => 'rss',
        default => 'link',
    };
@endphp
@include('theme::icons.'.$icon)
