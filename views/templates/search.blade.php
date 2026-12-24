{{--
    Causerie: search. The search header (the one h1, the form, how many were found) and its results as rows,
    each with the snippet where the matches are marked, then the pages. The form is a plain GET to the site's address with the field `s`, so a result page is
    /?s=word. Empty states: a blank query, and a query with no results; both offer the form and the sections.

    Takes $page, a ListingView of kind search: ->subject->title, ->search (SearchDetails: query, results, total,
    totalCapped, empty), ->pagination. The results are $page->search->results, not $page->items.

    An editor can publish recommended stories in the
    discovery-stories region below the empty states.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@section('template', 'search')

@php
    $search = $page->search;
    $query = $search?->query ?? '';
    $blank = $search === null || $search->empty;
    $results = $search?->results ?? [];
    $heading = $page->subject?->title ?? ($blank ? __('Search :site', ['site' => $site->name]) : __('Results for “:query”', ['query' => $query]));

    $countText = '';
    if (! $blank && $results !== []) {
        $formatted = \Illuminate\Support\Number::format($search->total, locale: app()->getLocale());
        $countText = $search->totalCapped
            ? __('More than :count results', ['count' => $formatted])
            : ($search->total === 1 ? __('1 result') : __(':count results', ['count' => $formatted]));
    }
@endphp

@section('main')
    <header class="pt-8 pb-6 border-b border-ink">
        <h1 class="hed hed-page">{{ $heading }}</h1>
        @include('theme::partials.listing-search-form', ['id' => 'search-term', 'value' => $query])
        @if (count($search->sections ?? []) > 1)
            <ul class="flex gap-2 mt-6 overflow-x-auto [scrollbar-width:none] -mx-1 px-1 py-1" aria-label="{{ __('Filter results') }}">
                <li><a href="{{ $search->allUrl }}" class="chip"@if ($search->section === null) aria-current="true"@endif>{{ __('All') }} <span class="opacity-70 font-medium">{{ $search->allTotal }}</span></a></li>
                @foreach ($search->sections as $section)
                    <li><a href="{{ $section->url }}" class="chip"@if ($section->current) aria-current="true"@endif>{{ $section->label }} <span class="opacity-70 font-medium">{{ $section->count }}</span></a></li>
                @endforeach
            </ul>
        @endif
        @if ($countText !== '')
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 mt-5">
                <p class="meta">{{ $countText }}</p>
                @include('theme::partials.listing-tools', ['sorts' => $page->sorts ?? null])
            </div>
        @endif
    </header>

    @if ($blank)
        <section class="py-12 pb-16" aria-labelledby="search-blank">
            <h2 id="search-blank" class="hed hed-lg">{{ __('Type a word to start searching') }}</h2>
            <p class="deck text-[1.125rem] mt-3 max-w-[34rem]">{{ __('Search the titles and text of every story, or pick a section.') }}</p>
            @include('theme::partials.listing-sections', ['class' => 'mt-6'])
        </section>
    @elseif ($results === [])
        <section class="py-12 pb-16" aria-labelledby="search-none">
            <h2 id="search-none" class="hed hed-lg">{{ __('No stories match that search') }}</h2>
            <p class="deck text-[1.125rem] mt-3 max-w-[34rem]">{{ __('Check the spelling, try one shorter word, or pick a section below.') }}</p>
            @include('theme::partials.listing-sections', ['class' => 'mt-6'])
        </section>
    @else
        <section class="pb-16" aria-label="{{ __('Search results') }}">
            <div class="listing-rows">
                @foreach ($results as $result)
                    @include('theme::partials.card', ['item' => $result->item, 'level' => 2, 'showMinutes' => true, 'snippetHtml' => ($result->snippetHtml !== '') ? $result->snippetHtml : null])
                    @include('theme::partials.between', ['after' => $loop->iteration, 'last' => $loop->last])
                @endforeach
            </div>

            @include('theme::partials.pagination', ['pagination' => $page->pagination])
        </section>
    @endif
    @if ($blank || $results === [])
        <div class="region-discovery-stories pb-16"><x-teme::region name="discovery-stories" /></div>
    @endif
@endsection
