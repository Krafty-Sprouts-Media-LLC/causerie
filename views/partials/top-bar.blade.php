{{--
    The top bar, on every page: who publishes the site, which opens the list of its sister sites, and at the other end
    the page's language, which opens the list of its other versions. Each side is left out when it has nothing to say,
    and the bar with them. Both lists open with no script; theme.js only closes them.

    The publisher's name is a setting and the sites are the Sister sites menu. The few words under a site are the menu
    item's description, which Teme has since 3.1. Without one, they may follow a bar in its label, as in "Inquiral |
    Answers and explainers". When the first link is the publisher itself, a line sets it
    apart. The languages are Teme's $alternates: only those this page can be read in, however many there are.

    @package causerie
    @since   0.2.0
--}}
@php
    $publisher = trim((string) ($themeSettings['publisher'] ?? ''));
    [$before, $after] = array_pad(explode(':name', __('A :name publication'), 2), 2, '');
    $sites = array_map(function (array $item): array {
        $about = trim((string) ($item['description'] ?? ''));
        [$name, $about] = $about !== '' ? [$item['label'], $about] : array_pad(array_map('trim', explode('|', $item['label'], 2)), 2, '');

        return [...$item, 'name' => $name, 'about' => $about];
    }, array_values(array_filter($navigation['network'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null)));
    $versions = $alternates ?? [];
    $reading = array_find($versions, fn ($version): bool => $version->current);
    $hasLanguages = count($versions) > 1;
@endphp
@if ($publisher !== '' || $hasLanguages)
    <div class="top-bar lg:ms-[17rem] relative z-50 bg-surface border-b border-rule">
        <div class="wrap min-h-10 flex items-center justify-between gap-4">
            @if ($publisher !== '' && $sites !== [])
                <details class="top-pick">
                    <summary><span class="truncate"><span class="hidden sm:inline">{{ $before }}</span><b><bdi>{{ $publisher }}</bdi></b><span class="hidden sm:inline">{{ $after }}</span></span>@include('theme::icons.caret-down', ['class' => 'top-caret'])</summary>
                    <ul class="top-list start-0 w-[18rem]">
                        @foreach ($sites as $item)
                            <li @class(['border-b border-rule mb-1.5 pb-1.5' => $loop->first && ! $loop->last && strcasecmp($item['name'], $publisher) === 0])><a href="{{ $item['url'] }}"@if ($item['opensNewTab']) target="_blank" rel="noopener"@endif><b>{{ $item['name'] }}</b>@if ($item['about'] !== '')<span>{{ $item['about'] }}</span>@endif</a></li>
                        @endforeach
                    </ul>
                </details>
            @elseif ($publisher !== '')
                <p class="top-line truncate"><span class="hidden sm:inline">{{ $before }}</span><b><bdi>{{ $publisher }}</bdi></b><span class="hidden sm:inline">{{ $after }}</span></p>
            @endif
            @if ($hasLanguages)
                <details class="top-pick shrink-0 ms-auto">
                    <summary>@include('theme::icons.globe', ['class' => 'text-base'])<span class="sr-only">{{ __('Change language') }}</span><b>{{ $reading->name ?? $language->name }}</b>@include('theme::icons.caret-down', ['class' => 'top-caret'])</summary>
                    <ul class="top-list end-0 {{ count($versions) > 6 ? 'w-[13rem] sm:w-[22rem] sm:grid grid-cols-2 gap-x-1' : 'w-[13rem]' }}">
                        @foreach ($versions as $version)
                            <li><a class="lang-pick" href="{{ $version->url }}" lang="{{ $version->tag }}" hreflang="{{ $version->tag }}"@if ($version->current) aria-current="page"@endif><span>{{ $version->name }}</span>@if ($version->current)@include('theme::icons.check')@endif</a></li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    </div>
@endif
