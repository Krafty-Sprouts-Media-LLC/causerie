{{--
    Causerie: the home page (the latest stories), drawn for the front page and its numbered pages, and for a posts page
    that is not the front. Page 1 draws, top to bottom: the top stories strip (above <main>), the title, the cover story
    with its overlapping headline card, "Also today" (three small stories), an advertisement, "The long read", the
    grid "More to explore" with its pages, "From the sections", and "Most read" beside an advertisement. A numbered
    page (2 and on) draws the title and the grid only.

    Takes $page (LatestView: ->lead, ->featured, ->feed with ->items, ->pagination and ->subject), $site and
    $isFront. Four blocks are filled by the site's editors through regions, drawn by the theme's featured-posts card
    (views/cards/featured-posts.blade.php) and shaped by the wrapper class around each (see home.css):
    home-also-today (replaces the three stories drawn from the pinned posts), home-long-read, home-sections (up to
    four lists), home-most-read. The advertisement slots are the regions ad-leaderboard, ad-in-feed and
    ad-rectangle; each slot hides itself while empty.

    The top stories strip, the cover story, "Also today", the grid and list buttons and the icon pattern each have a
    switch. A switch never loses a story: one it would have shown goes into the grid.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@php
    $showLayoutToggle = (bool) ($themeSettings['show_layout_toggle'] ?? true);
    $showTopStories = (bool) ($themeSettings['home_top_stories'] ?? true);
    $showCover = (bool) ($themeSettings['home_cover'] ?? true);
    $showAlsoToday = (bool) ($themeSettings['home_also_today'] ?? true);

    $title = $isFront ? __('Today on :site', ['site' => $site->name]) : ($page->feed->subject?->title ?? __('Latest stories'));

    // The stories on this page. The lead and the pinned stories exist on page 1 only.
    $lead = $page->lead;
    $pinned = array_values($page->featured);
    $feed = array_values($page->feed->items);
    $firstPage = $lead !== null;
    $storyCount = ($firstPage ? 1 : 0) + count($pinned) + count($feed);
    $showEditionDate = $isFront && $page->feed->pagination->current === 1;

    // The top stories strip: the lead, the pinned stories, then the newest of the feed.
    $topStories = $firstPage && $showTopStories ? array_slice([$lead, ...$pinned, ...$feed], 0, 4) : [];

    // The icon pattern, one tile as a CSS value (empty while the pattern is off).
    $patternTile = trim(view('theme::partials.home-pattern', [
        'pattern' => $themeSettings['pattern'] ?? 'none',
        'strength' => $themeSettings['pattern_strength'] ?? 'subtle',
        'accent' => $themeSettings['pattern_accent'] ?? '',
    ])->render());
@endphp

@section('template', 'latest')

@if ($firstPage && $showAlsoToday)
    @section('causerie-also-today-slot')
        <x-teme::region name="home-also-today" />
    @endsection
@endif

@php
    // Only the theme's own story markup replaces the fallback, not other region hook output.
    $hasAlsoTodayRegion = str_contains($__env->yieldContent('causerie-also-today-slot'), 'class="fp-item"');
    $alsoToday = $firstPage && $showAlsoToday && ! $hasAlsoTodayRegion
        ? ($pinned !== [] ? $pinned : array_slice($feed, 0, 3))
        : [];
    // A presentation switch must not remove a story from the page.
    $gridItems = [
        ...($lead !== null && ! $showCover ? [$lead] : []),
        ...($alsoToday === [] ? $pinned : []),
        ...($pinned === [] ? array_slice($feed, count($alsoToday)) : $feed),
    ];
@endphp

@section('before')
    @if ($topStories !== [])
        {{-- Top stories: ranked, no marquee --}}
        <section class="border-b border-rule" aria-labelledby="top-stories-label">
            <div class="wrap">
                <ol class="flex gap-x-8 overflow-x-auto py-3.5 [scrollbar-width:none]">
                    <li id="top-stories-label" class="shrink-0 kicker self-center text-ink">{{ __('Top stories') }}</li>
                    @foreach ($topStories as $item)
                        <li class="story shrink-0 flex items-baseline gap-2.5 max-w-[19rem]">
                            <span class="rank text-[1.375rem]" aria-hidden="true">{{ $loop->iteration }}</span>
                            <span class="hed text-[.9375rem] font-semibold leading-snug [text-wrap:wrap] line-clamp-2"><a href="{{ $item->url }}">{{ $item->title }}</a></span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif
@endsection

@section('main')
    {{-- The edition date, title, and count on this page --}}
    <header class="pt-8 pb-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
        <div>
            @if ($showEditionDate)
                <time class="meta block font-semibold" data-edition-date></time>
            @endif
            <h1 class="hed hed-page{{ $showEditionDate ? ' mt-1.5' : '' }}">{{ $title }}</h1>
        </div>
        @if ($storyCount > 0)
            <p class="meta pb-1.5">{{ trans_choice(':count story on this page|:count stories on this page', $storyCount, ['count' => $storyCount]) }}</p>
        @endif
    </header>

    @if ($storyCount === 0)
        {{-- Nothing published yet --}}
        <div class="py-14 max-w-[30rem]">
            <p class="hed hed-lg">{{ __('No stories yet') }}</p>
            <p class="deck mt-2.5">{{ __('Our writers are working on it. Check back soon.') }}</p>
        </div>
    @endif

    @if ($firstPage && $showCover)
        {{-- Cover story: the headline card sits over the picture --}}
        <article class="story" aria-label="{{ __('Cover story') }}">
            @if ($lead->image !== null)
                <div class="media aspect-[4/3] sm:aspect-[21/10]">
                    <x-teme::image :id="$lead->image->id" context="cover" :priority="true" :alt="$lead->image->alt" :decorative="$lead->image->decorative" />
                </div>
            @endif
            <div class="relative bg-white {{ $lead->image !== null ? 'pt-5 sm:-mt-24 sm:me-[12%] lg:me-[30%] sm:pt-7 sm:pe-9 sm:rounded-se-[var(--radius-box)]' : 'border-t border-ink pt-6' }}">
                @if ($lead->kicker !== null)
                    <p class="kicker">{{ $lead->kicker->name }}</p>
                @endif
                <h2 class="hed hed-xl mt-2.5"><a href="{{ $lead->url }}">{{ $lead->title }}</a></h2>
                @if ($lead->standfirst !== null && $lead->standfirst !== '')
                    <p class="deck text-[1.125rem] mt-3.5 max-w-[38rem]">{{ $lead->standfirst }}</p>
                @endif
                <p class="meta mt-3.5">@include('theme::partials.byline', ['authors' => $lead->authors, 'publishedText' => $lead->publishedText, 'published' => $lead->published])</p>
            </div>
        </article>
    @endif

    @if ($firstPage && $showAlsoToday)
        {{-- Also today: the pinned stories, or the newest of the feed. An editor's list in the region replaces it. --}}
        @if ($alsoToday !== [])
            <section class="home-also-today grid md:grid-cols-3 gap-x-8 gap-y-6 mt-9 pt-7 border-t border-ink" aria-label="{{ __('Also today') }}">
                @foreach ($alsoToday as $item)
                    @php
                        $thumb = $item->image !== null;
                    @endphp
                    <article class="story grid {{ $thumb ? 'grid-cols-[minmax(0,1fr)_6rem]' : 'grid-cols-1' }} gap-4 items-start">
                        <div>
                            @if ($item->kicker !== null)
                                <p class="kicker">{{ $item->kicker->name }}</p>
                            @endif
                            <h2 class="hed hed-sm mt-1.5"><a href="{{ $item->url }}">{{ $item->title }}</a></h2>
                            <p class="meta mt-2">@include('theme::partials.byline', ['authors' => $item->authors, 'publishedText' => $item->publishedText, 'published' => $item->published])</p>
                        </div>
                        @if ($thumb)
                            <div class="media aspect-square"><x-teme::image :id="$item->image->id" context="square" :decorative="true" /></div>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif
        <div class="home-slot region-also-today">@yield('causerie-also-today-slot')</div>
    @endif

    @if ($firstPage)
        {{-- Advertisement: leaderboard --}}
        @include('theme::partials.ad', ['region' => 'ad-leaderboard', 'class' => 'mt-10'])

        {{-- The long read: the brand colour carries it --}}
        <div class="home-slot region-long-read on-rail{{ $patternTile !== '' ? ' patterned' : '' }}"@if ($patternTile !== '') style="--causerie-pattern: {{ $patternTile }}"@endif>
            <x-teme::region name="home-long-read" />
        </div>
    @endif

    {{-- The grid: every other story of this page, with the layout switch --}}
    @if ($gridItems !== [])
        <section class="pt-12 pb-4" aria-labelledby="grid-title" data-layout>
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 border-t border-ink pt-5">
                <h2 id="grid-title" class="hed hed-lg">{{ __('More to explore') }}</h2>
                @if ($showLayoutToggle)
                    <div class="seg hidden sm:inline-flex" role="group" aria-label="{{ __('Layout') }}" data-needs-js>
                        <button type="button" aria-pressed="true" data-view="grid" aria-label="{{ __('Grid layout') }}">@include('theme::icons.squares-four', ['class' => 'text-base'])</button>
                        <button type="button" aria-pressed="false" data-view="list" aria-label="{{ __('List layout') }}">@include('theme::icons.rows', ['class' => 'text-base'])</button>
                    </div>
                @endif
            </div>

            <div class="home-feed feed mt-7" data-feed>
                @foreach ($gridItems as $item)
                    @include('theme::partials.card', ['item' => $item, 'level' => 3])
                    @include('theme::partials.between', ['after' => $loop->iteration, 'last' => $loop->last])
                    @if (($loop->iteration === 4 || ($loop->last && $loop->count < 4)))
                        {{-- Advertisement: in the feed, across the row in both layouts --}}
                        @include('theme::partials.ad', ['region' => 'ad-in-feed', 'class' => 'home-feed-ad col-span-full'])
                    @endif
                @endforeach
            </div>

            @include('theme::partials.pagination', ['pagination' => $page->feed->pagination])
        </section>
    @elseif ($page->feed->pagination->previous !== null || $page->feed->pagination->next !== null)
        @include('theme::partials.pagination', ['pagination' => $page->feed->pagination])
    @endif

    @if ($firstPage)
        {{-- From the sections: up to four lists, each filed under a section by the editor --}}
        <div class="home-slot region-sections"><x-teme::region name="home-sections" /></div>

        {{-- Most read: an editor's ranked list, with the last advertisement beside it. --}}
        <div class="home-most">
            <div class="home-slot region-most-read"><x-teme::region name="home-most-read" /></div>
            @include('theme::partials.ad', ['region' => 'ad-rectangle'])
        </div>
    @endif
@endsection
