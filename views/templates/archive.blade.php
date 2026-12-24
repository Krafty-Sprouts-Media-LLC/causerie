{{--
    Causerie: archive. One template for a section or topic (a term), a date and a content type: the section
    header (breadcrumb, the one h1, description, topic chips), a leaderboard advertisement, the lead
    story of the section, then the rest as a grid or list the reader chooses, an in-feed advertisement and the
    pages.

    Takes $page, a ListingView: ->subject (kind, title, description, image, taxonomy, parent, children), ->items,
    ->pagination, ->breadcrumbs. The lead story is the first item of page 1 only; later pages are the grid alone.

    Left out because Teme cannot give it: the story count (only this page's items are known, never the total), the
    sort control (a listing has one order, newest first) and "show more" (real pagination replaces it).

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@section('template', 'archive')

@php
    $subject = $page->subject;
    $title = $subject?->title ?? $site->name;

    $crumbs = $page->breadcrumbs;
    if (! is_array($crumbs) || count($crumbs) < 2) {
        $crumbs = [(object) ['name' => $site->name, 'url' => $language->home ?? $site->url], (object) ['name' => $title, 'url' => '']];
    }

    $items = array_values($page->items);
    $lead = ($page->pagination->current === 1) ? ($items[0] ?? null) : null;
    $rest = $lead !== null ? array_slice($items, 1) : $items;
    $children = $subject?->children ?? [];
@endphp

@section('main')
    <header class="pt-8 pb-7 border-b border-ink">
        @include('theme::partials.breadcrumbs', ['crumbs' => $crumbs])
        <div class="mt-4 grid gap-x-10 gap-y-5 items-end">
            <div class="min-w-0">
                <h1 class="hed hed-page">{{ $title }}</h1>
                @if (($subject?->description ?? '') !== '')
                    <p class="deck text-[1.125rem] mt-3 max-w-[40rem]">{{ $subject->description }}</p>
                @endif
                @if ($children !== [])
                    <ul class="flex gap-2 mt-5 overflow-x-auto [scrollbar-width:none] -mx-1 px-1 py-1" aria-label="{{ __('Topics in :title', ['title' => $title]) }}">
                        @if ($subject?->url !== null)
                            <li><a href="{{ $subject->url }}" class="chip" aria-current="page">{{ __('All') }}</a></li>
                        @endif
                        @foreach ($children as $child)
                            <li><a href="{{ $child->url }}" class="chip">{{ $child->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </header>

    @include('theme::partials.ad', ['region' => 'ad-leaderboard', 'class' => 'mt-7'])

    @if ($lead !== null)
        <article class="story grid {{ $lead->image !== null ? 'lg:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]' : '' }} gap-x-10 gap-y-5 items-center mt-9" aria-label="{{ __('Latest in :title', ['title' => $title]) }}">
            @if ($lead->image !== null)
                <div class="media aspect-[16/10]"><x-teme::image :id="$lead->image->id" context="hero" :priority="true" :decorative="true" /></div>
            @endif
            <div class="min-w-0">
                <p class="kicker">{{ __('Latest') }}</p>
                <h2 class="hed hed-xl mt-2.5"><a href="{{ $lead->url }}">{{ $lead->title }}</a></h2>
                @if (($lead->standfirst ?? '') !== '')
                    <p class="deck text-[1.125rem] mt-3.5">{{ $lead->standfirst }}</p>
                @endif
                <p class="meta mt-3.5">@include('theme::partials.byline', ['authors' => $lead->authors, 'publishedText' => $lead->publishedText, 'published' => $lead->published])</p>
            </div>
        </article>
    @endif

    @if ($rest !== [])
        <section class="pt-12 pb-16" aria-labelledby="listing-title" data-layout>
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 border-t border-ink pt-5">
                <h2 id="listing-title" class="hed hed-lg">{{ __('All stories in :title', ['title' => $title]) }}</h2>
                @if ($themeSettings['show_layout_toggle'] ?? true)
                    <div class="seg hidden sm:inline-flex" role="group" aria-label="{{ __('Layout') }}" data-needs-js>
                        <button type="button" aria-pressed="true" data-view="grid" aria-label="{{ __('Grid layout') }}">@include('theme::icons.squares-four', ['class' => 'text-base'])</button>
                        <button type="button" aria-pressed="false" data-view="list" aria-label="{{ __('List layout') }}">@include('theme::icons.rows', ['class' => 'text-base'])</button>
                    </div>
                @endif
            </div>

            <div class="listing-feed feed mt-7" data-feed>
                @foreach ($rest as $item)
                    @include('theme::partials.card', ['item' => $item])
                    @include('theme::partials.between', ['after' => $loop->iteration, 'last' => $loop->last])
                @endforeach

                @include('theme::partials.ad', ['region' => 'ad-in-feed', 'class' => 'py-2 sm:py-0'])
            </div>

            @include('theme::partials.pagination', ['pagination' => $page->pagination])
        </section>
    @elseif ($lead !== null)
        <div class="pb-16">
            @include('theme::partials.pagination', ['pagination' => $page->pagination])
        </div>
    @else
        <section class="py-12 pb-16" aria-labelledby="listing-empty">
            <h2 id="listing-empty" class="hed hed-lg">{{ __('Nothing here yet') }}</h2>
            <p class="deck text-[1.125rem] mt-3 max-w-[34rem]">{{ __('No stories have been published here. Search for something, or pick a section.') }}</p>
            @include('theme::partials.listing-search-form', ['id' => 'archive-search', 'class' => 'mt-6 max-w-[36rem]'])
            @include('theme::partials.listing-sections', ['class' => 'mt-6'])
        </section>
    @endif
@endsection
