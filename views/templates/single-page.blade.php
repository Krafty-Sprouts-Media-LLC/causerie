{{--
    Causerie: a static page (About, Contact, a policy). The article's frame without what a page leaves out: no reading bar,
    no byline or share row, no ads, no "Read next", tags, author card or related stories. Top to bottom: the breadcrumb,
    the title, the deck and "Last updated", the featured image when there is one, the shown fields, the body, the pages
    under this one, and the comments when Teme gives the page a thread. The rail's "In this story" list (the `toc`
    section) is built from the body's h2 headings that carry an id.

    Takes $page (ArticleView), $site, $themeSettings and $isFront. There is exactly one <h1>, on the front page too.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@php
    $showContents = (bool) ($themeSettings['show_contents'] ?? true);
    $showUpdated = (bool) ($themeSettings['show_updated_date'] ?? true);
    $childrenHeading = __('In this section');
    $showPageComments = (bool) ($themeSettings['show_comments'] ?? true);

    $hasCrumbs = is_array($page->breadcrumbs) && count($page->breadcrumbs) > 1;
    $lastChange = $page->updated ?? $page->published;
    $lastChangeText = $page->updatedText ?? $page->publishedText;
    $hasLead = $page->lead !== null && $page->leadIsFeatured;
@endphp

@section('template', 'single-page')
@section('main-class', 'article-page')

@section('main')
    <article class="article-main pt-8 pb-16">
        @if ($hasCrumbs)
            @include('theme::partials.breadcrumbs', ['crumbs' => $page->breadcrumbs])
        @endif

        <header class="{{ $hasCrumbs ? 'mt-5' : '' }} pb-7 border-b border-ink">
            <h1 class="hed hed-page">{{ $page->title }}</h1>
            @if ($page->standfirst !== null && $page->standfirst !== '')
                <p class="deck text-[1.3125rem] leading-[1.45] mt-5">{{ $page->standfirst }}</p>
            @endif
            @if ($showUpdated)
                <p class="meta mt-4"><time datetime="{{ $lastChange->format(DATE_ATOM) }}">{{ __('Last updated :date', ['date' => $lastChangeText]) }}</time></p>
            @endif
        </header>

        @if ($hasLead)
            <figure class="mt-8">
                <div class="media aspect-[16/10]"><x-teme::image :id="$page->lead->id" context="hero" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" /></div>
                @if (($page->lead->caption ?? '') !== '' || ($page->lead->credit ?? '') !== '')
                    <figcaption class="meta mt-2.5">{{ $page->lead->caption }}@if (($page->lead->credit ?? '') !== '') <span class="whitespace-nowrap">{{ $page->lead->credit }}</span>@endif</figcaption>
                @endif
            </figure>
        @endif

        @include('theme::partials.article-fields', ['fields' => $page->shownFields('before'), 'class' => 'mt-8'])

        <div class="mt-8">
            @include('theme::partials.article-body', ['html' => $page->bodyHtml, 'headings' => $showContents ? $page->headings : []])
        </div>

        @include('theme::partials.article-fields', ['fields' => $page->shownFields('after'), 'class' => 'mt-8'])

        @if ($page->children !== [])
            <nav class="mt-12 border-t border-ink pt-5" aria-labelledby="children-title">
                <h2 id="children-title" class="hed hed-lg">{{ $childrenHeading }}</h2>
                <ul class="mt-4 divide-y divide-rule border-y border-rule">
                    @foreach ($page->children as $child)
                        <li><a href="{{ $child->url }}" class="flex items-center justify-between gap-4 py-3.5 font-bold hover:text-rail">{{ $child->title }}@include('theme::icons.arrow-right', ['class' => 'text-rail shrink-0'])</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($showPageComments)
            @include('theme::partials.comments-thread', ['comments' => $page->comments])
        @endif
    </article>
@endsection
