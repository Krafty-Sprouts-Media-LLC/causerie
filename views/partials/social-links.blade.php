{{--
    The follow icons, from the first of these the site has: the Follow icons menu, the social links under Settings ›
    General (Teme 3.1 and later, with Teme's own icons), or the site's feed. A link's name is the button's name, so an
    editor writes "Instagram", not an icon. Takes $class for the row.

    @package causerie
    @since   0.2.0
--}}
@php
    $links = $navigation['social'] ?? null;
    $own = $links === null ? ($site->social ?? []) : [];
    if ($links === null && $own === []) {
        $feed = ($site->feedUrl ?? '') !== '' ? $site->feedUrl : rtrim($language->home ?? $site->url, '/').'/feed/';
        $links = [['url' => $feed, 'label' => __('RSS'), 'opensNewTab' => false, 'network' => 'rss']];
    }
@endphp
@if ($own !== [] || $links !== [])
    <ul class="flex flex-wrap gap-1 {{ $class ?? '' }}" aria-label="{{ __('Social links') }}">
        @foreach ($own as $link)
            <li><a href="{{ $link->url }}" class="icon-btn" aria-label="{{ $link->name }}" rel="me noopener">{!! $link->icon() !!}</a></li>
        @endforeach
        @foreach ($links ?? [] as $link)
            @if ($link['url'] !== null)
                <li><a href="{{ $link['url'] }}" class="icon-btn" aria-label="{{ $link['label'] }}" rel="me noopener"@if ($link['opensNewTab']) target="_blank"@endif>@include('theme::partials.link-icon', ['url' => $link['url'], 'network' => $link['network'] ?? null])</a></li>
            @endif
        @endforeach
    </ul>
@endif
