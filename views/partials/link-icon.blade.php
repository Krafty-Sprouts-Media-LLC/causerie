{{--
    The icon for a link to somewhere else, chosen from its address: a network it knows, a feed, or a plain link. Takes $url.

    @package causerie
    @since   0.2.0
--}}
@php
    $host = preg_replace('/^www\./', '', strtolower((string) parse_url((string) $url, PHP_URL_HOST)));
    $path = strtolower((string) parse_url((string) $url, PHP_URL_PATH));
    $icon = match (true) {
        str_ends_with($host, 'instagram.com') => 'instagram-logo',
        in_array($host, ['x.com', 'twitter.com'], true) => 'x-logo',
        str_contains($host, 'pinterest.') => 'pinterest-logo',
        str_ends_with($host, 'facebook.com') => 'facebook-logo',
        str_ends_with($host, 'linkedin.com') => 'linkedin-logo',
        in_array($host, ['t.me', 'telegram.me'], true) => 'telegram-logo',
        str_ends_with($host, 'reddit.com') => 'reddit-logo',
        str_contains($path, 'feed') || str_contains($path, 'rss') => 'rss',
        default => 'link',
    };
@endphp
@include('theme::icons.'.$icon)
