{{--
    The ONE nav: "All stories", then each section of the primary menu with a caret that opens its topics. The
    section's own link always goes to its page. The section the reader is in (or in one of whose topics they are)
    starts open. Takes $mobile, true inside the small-screen menu, where the touch targets are larger, and optionally
    $sections, the menu items to draw instead of the primary menu.

    @package causerie
    @since   0.2.0
--}}
@php
    $sections = $sections ?? $navigation['primary'] ?? [];
    $mobile = $mobile ?? false;
    $siteHost = (string) parse_url($site->url, PHP_URL_HOST);
    $sitePath = static function (?string $url) use ($siteHost): ?string {
        if ($url === null || $url === '') {
            return null;
        }

        $parts = parse_url($url);
        if ($parts === false || (isset($parts['host']) && strcasecmp($parts['host'], $siteHost) !== 0)) {
            return null;
        }

        $path = $parts['path'] ?? '';

        return str_starts_with($path, '/') ? (rtrim($path, '/') ?: '/') : null;
    };
    // A story's category links sit between the home and article crumbs.
    $trail = array_map(static fn (object $crumb): ?string => $sitePath($crumb->url), array_slice($page->breadcrumbs ?? [], 1, -1));
    $kickerPath = $sitePath($page->kicker->url ?? null);
    if ($kickerPath !== null) {
        $trail[] = $kickerPath;
    }
    $inTrail = static fn (?string $url): bool => ($path = $sitePath($url)) !== null && in_array($path, $trail, true);
@endphp
<a href="{{ $site->url }}" class="rail-link{{ $isFront ? ' on' : '' }}" @if ($isFront) aria-current="page" @endif>
    {{ __('All stories') }}
</a>
@foreach ($sections as $section)
    @php
        $topics = $section['children'] ?? [];
        $inside = $section['current'] || $inTrail($section['url']) || collect($topics)->contains(fn ($topic) => $topic['current'] || $inTrail($topic['url']));
        $sectionId = 'rail-'.($mobile ? 'm-' : 'd-').$loop->index;
    @endphp
    <div x-data="railSection" data-open="{{ $inside ? 'true' : 'false' }}">
        <div class="flex items-center gap-1">
            @if ($section['url'] !== null)
                <a href="{{ $section['url'] }}" class="rail-link flex-1{{ $inside ? ' on' : '' }}" @if ($section['current']) aria-current="page" @endif @if ($section['opensNewTab']) target="_blank" rel="noopener" @endif>{{ $section['label'] }}</a>
            @else
                <span class="rail-link flex-1{{ $inside ? ' on' : '' }}">{{ $section['label'] }}</span>
            @endif
            @if ($topics !== [])
                <button type="button" class="rail-caret {{ $mobile ? 'w-11 h-11' : '' }}" @click="toggle" :aria-expanded="open" aria-controls="{{ $sectionId }}" aria-label="{{ __('Topics in :section', ['section' => $section['label']]) }}">
                    <span class="transition-transform" :class="caretClass">@include('theme::icons.caret-down', ['class' => 'text-sm'])</span>
                </button>
            @endif
        </div>
        @if ($topics !== [])
            <ul id="{{ $sectionId }}" x-show="open" x-cloak class="rail-sub">
                @foreach ($topics as $topic)
                    <li><a href="{{ $topic['url'] ?? '#' }}" @class(['font-bold text-white' => $topic['current'] || $inTrail($topic['url']), 'py-2' => $mobile]) @if ($topic['current']) aria-current="page" @endif>{{ $topic['label'] }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>
@endforeach
