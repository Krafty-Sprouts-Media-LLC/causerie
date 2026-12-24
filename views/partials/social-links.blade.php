{{--
    The social menu as icon buttons. Each item's icon is chosen from its address
    (link-icon). The item's label is the button's name, so an editor writes "Instagram", not
    an icon. Without an assigned menu, use the site's own RSS feed. Takes $class for the row.

    @package causerie
    @since   0.2.0
--}}
@php
    $links = $navigation['social'] ?? [[
        'url' => rtrim($language->home ?? $site->url, '/').'/feed/',
        'label' => __('RSS'),
        'opensNewTab' => false,
    ]];
@endphp
@if ($links !== [])
    <ul class="flex gap-1 {{ $class ?? '' }}" aria-label="{{ __('Social links') }}">
        @foreach ($links as $link)
            @if ($link['url'] !== null)
                <li><a href="{{ $link['url'] }}" class="icon-btn" aria-label="{{ $link['label'] }}" rel="me noopener"@if ($link['opensNewTab']) target="_blank"@endif>@include('theme::partials.link-icon', ['url' => $link['url']])</a></li>
            @endif
        @endforeach
    </ul>
@endif
