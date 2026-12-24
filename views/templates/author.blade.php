{{--
    Causerie: author. A writer's page: the profile block (portrait, the one h1 with their name, their bio) and
    the stories they wrote as rows, then the pages.

    Takes $page, a ListingView of kind author: ->subject (title = the name, description = the bio, image = the
    portrait, url), ->items, ->pagination, ->breadcrumbs.

    The role, what they cover, their links and the count are shown when the writer filled them in.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@section('template', 'author')

@php
    $subject = $page->subject;
    $name = $subject?->title ?? $site->name;
    $portrait = $subject?->image;
    $facts = array_filter([
        __('Covers') => $subject->coverage ?? null,
        __('Published') => ($subject->publishedCount ?? null) === null ? null : trans_choice(':count story|:count stories', $subject->publishedCount, ['count' => \Illuminate\Support\Number::format($subject->publishedCount, locale: app()->getLocale())]),
    ], fn (?string $fact): bool => ($fact ?? '') !== '');

    $crumbs = $page->breadcrumbs;
    if (! is_array($crumbs) || count($crumbs) < 2) {
        $crumbs = [(object) ['name' => $site->name, 'url' => $language->home ?? $site->url], (object) ['name' => $name, 'url' => '']];
    }

    $items = array_values($page->items);
@endphp

@section('main')
    <header class="pt-8 pb-9 border-b border-ink">
        @include('theme::partials.breadcrumbs', ['crumbs' => $crumbs])

        <div class="grid md:grid-cols-[10rem_minmax(0,1fr)] xl:grid-cols-[10rem_minmax(0,1fr)_18rem] gap-x-10 gap-y-7 mt-7">
            @if ($portrait !== null)
                <div class="media w-28 h-28 md:w-40 md:h-40 rounded-full"><x-teme::image :id="$portrait->id" context="avatar" :decorative="true" :priority="true" /></div>
            @else
                @include('theme::partials.article-avatar', ['name' => $name, 'class' => 'w-28 h-28 md:w-40 md:h-40 text-4xl md:text-5xl'])
            @endif
            <div class="min-w-0">
                <p class="kicker">{{ ($subject->role ?? '') !== '' ? $subject->role : __('Writer') }}</p>
                <h1 class="hed hed-page mt-2">{{ $name }}</h1>
                @if (($subject?->description ?? '') !== '')
                    <p class="deck text-[1.125rem] mt-4 max-w-[38rem]">{{ $subject->description }}</p>
                @endif
                @if (($subject->links ?? []) !== [])
                    <ul class="flex flex-wrap items-center gap-2 mt-6">
                        @foreach ($subject->links as $link)
                            <li><a href="{{ $link->url }}" class="chip" rel="me noopener">@include('theme::partials.link-icon', ['url' => $link->url]){{ $link->label }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            @if ($facts !== [])
                <dl class="md:col-span-2 xl:col-span-1 grid grid-cols-2 xl:grid-cols-1 gap-x-8 gap-y-5 content-start self-start bg-surface rounded-[var(--radius-box)] p-6">
                    @foreach ($facts as $label => $fact)
                        <div><dt class="meta">{{ $label }}</dt><dd class="font-bold mt-0.5">{{ $fact }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </div>
    </header>

    @if ($items !== [])
        <section class="pt-9 pb-16" aria-labelledby="author-stories">
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4">
                <h2 id="author-stories" class="hed hed-lg">{{ __('Latest from :name', ['name' => $name]) }}</h2>
                @include('theme::partials.listing-tools', ['sorts' => $page->sorts ?? null])
            </div>
            <div class="listing-rows mt-4">
                @foreach ($items as $item)
                    @include('theme::partials.card', ['item' => $item, 'showMinutes' => true])
                    @include('theme::partials.between', ['after' => $loop->iteration, 'last' => $loop->last])
                @endforeach
            </div>

            @include('theme::partials.pagination', ['pagination' => $page->pagination])
        </section>
    @else
        <section class="py-12 pb-16" aria-labelledby="author-empty">
            <h2 id="author-empty" class="hed hed-lg">{{ __('No stories yet') }}</h2>
            <p class="deck text-[1.125rem] mt-3 max-w-[34rem]">{{ __(':name has not published anything here yet.', ['name' => $name]) }}</p>
            <p class="mt-6"><a href="{{ $language->home ?? $site->url }}" class="btn btn-line">@include('theme::icons.arrow-left', ['class' => 'text-base']){{ __('Go to the home page') }}</a></p>
        </section>
    @endif
@endsection
