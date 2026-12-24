{{--
    Causerie: an article (a post, or any item the single template draws). Top to bottom: the reading
    bar, the banner ad, the breadcrumb, the headline, deck, byline and share row, the hero image, the
    body with an ad inside it, the second ad, the after-content region, the "Read next" strip, the tags, the share row
    again, the author cards, the comments, and beside all of it on wide screens the sticky half-page ad. Under the
    article: the related stories. The rail's "In this story" list (the `toc` section) is built from the body's h2
    headings that carry an id.

    Takes $page (ArticleView), $site, $themeSettings and $isFront. There is exactly one <h1>, on the front page too.
    Every block leaves itself out when its data is missing: no hero without a lead image that is the featured image, no
    byline name without an author, no comments when they are off, no ad while its region is empty.

    The ad slots are the regions ad-leaderboard, ad-in-article, ad-in-article-2 and ad-half-page (each hides itself
    while empty); after-content is the site editors' place for a callout, a button, Custom HTML or featured posts.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@php
    $showShare = (bool) ($themeSettings['show_share'] ?? true);
    $showReadingTime = (bool) ($themeSettings['show_reading_time'] ?? true);
    $showContents = (bool) ($themeSettings['show_contents'] ?? true);
    $showTags = (bool) ($themeSettings['show_tags'] ?? true);
    $showAuthorCard = (bool) ($themeSettings['show_author_card'] ?? true);
    $showRelated = (bool) ($themeSettings['show_related'] ?? true);
    $relatedHeading = __('Keep reading');
    $showComments = (bool) ($themeSettings['show_comments'] ?? true);

    $hasCrumbs = is_array($page->breadcrumbs) && count($page->breadcrumbs) > 1;
    // No story is offered twice: "Read next" takes the first related story, the inline card the next, the row the rest.
    $relatedLeft = $page->related;
    $readNext = $relatedLeft !== [] ? array_shift($relatedLeft) : null;
    $inlineRelated = $relatedLeft !== [] ? array_shift($relatedLeft) : null;
    $moreRelated = $showRelated ? $relatedLeft : [];
    $hasLead = $page->lead !== null && $page->leadIsFeatured;
    $fieldsBefore = $page->shownFields('before');
    $reviewer = null;
    $takeaways = [];
    foreach ($fieldsBefore as $index => $field) {
        if ($field->handle === 'reviewed_by' && in_array($field->type, ['text', 'entry'], true) && trim($field->text) !== '') {
            $reviewer = $field;
            unset($fieldsBefore[$index]);
        } elseif ($field->handle === 'takeaways' && $field->type === 'textarea' && trim($field->text) !== '') {
            $takeaways = array_filter(array_map('trim', preg_split('/\R/', $field->text) ?: []), static fn (string $line): bool => $line !== '');
            unset($fieldsBefore[$index]);
        }
    }
@endphp

@section('template', 'single')
@section('main-class', 'article-page')

@section('progress')
    <div class="progress" data-progress aria-hidden="true"></div>
@endsection

@section('main')
    @include('theme::partials.ad', ['region' => 'ad-leaderboard', 'class' => 'wrap pt-5'])
    <div class="article-cols">
        <article class="article-main pt-7 pb-6">
            @if ($hasCrumbs)
                @include('theme::partials.breadcrumbs', ['crumbs' => $page->breadcrumbs, 'above' => true])
            @endif

            <header class="{{ $hasCrumbs ? 'mt-5' : '' }}">
                @if (! $hasCrumbs && $page->kicker !== null)
                    <p class="kicker mb-2"><a href="{{ $page->kicker->url }}" class="hover:underline underline-offset-4">{{ $page->kicker->name }}</a></p>
                @endif
                <h1 class="hed hed-page">{{ $page->title }}</h1>
                @if ($page->standfirst !== null && $page->standfirst !== '')
                    <p class="deck text-[1.3125rem] leading-[1.45] mt-5">{{ $page->standfirst }}</p>
                @endif
                @include('theme::partials.article-byline', ['page' => $page, 'showReadingTime' => $showReadingTime, 'showShare' => $showShare])
                @if ($reviewer !== null)
                    <p class="meta mt-3">{{ $reviewer->label }} <strong class="text-ink">@if ($reviewer->url !== null)<a href="{{ $reviewer->url }}" class="underline underline-offset-4">{{ $reviewer->text }}</a>@else{{ $reviewer->text }}@endif</strong></p>
                @endif
            </header>

            @if ($hasLead)
                <figure class="mt-7">
                    <div class="media aspect-[16/10]"><x-teme::image :id="$page->lead->id" context="hero" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" /></div>
                    @if ((($page->lead->caption ?? '') !== '' || ($page->lead->credit ?? '') !== ''))
                        <figcaption class="meta mt-2.5">{{ $page->lead->caption }}@if (($page->lead->credit ?? '') !== '') <span class="whitespace-nowrap">{{ $page->lead->credit }}</span>@endif</figcaption>
                    @endif
                </figure>
            @endif

            @include('theme::partials.article-fields', ['fields' => $fieldsBefore, 'class' => 'mt-7'])

            <div class="mt-9">
                @if ($takeaways !== [])
                    <div class="takeaways mb-6">
                        <p class="hed hed-md">{{ __('The short version') }}</p>
                        <ul class="mt-3">
                            @foreach ($takeaways as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @include('theme::partials.article-body', ['html' => $page->bodyHtml, 'blocks' => $page->blocks, 'headings' => $showContents ? $page->headings : [], 'inline' => $inlineRelated])
            </div>

            @include('theme::partials.article-fields', ['fields' => $page->shownFields('after'), 'class' => 'mt-9'])

            @include('theme::partials.ad', ['region' => 'ad-in-article-2', 'class' => 'my-10'])

            <div class="article-after mt-10"><x-teme::region name="after-content" /></div>

            @if ($readNext !== null)
                <div class="mt-10">
                    @include('theme::partials.article-readnext', ['entry' => $readNext])
                </div>
            @endif

            @if ($showTags && $page->tags !== [])
                <div class="flex flex-wrap items-center gap-2 mt-9">
                    <span class="meta font-bold text-ink me-1">{{ __('Filed under') }}</span>
                    @foreach ($page->tags as $tag)
                        <a href="{{ $tag->url }}" rel="tag" class="chip">{{ $tag->name }}</a>
                    @endforeach
                </div>
            @endif

            @if ($showShare)
                @include('theme::partials.article-share', ['page' => $page, 'label' => __('Share this story'), 'class' => 'mt-5'])
            @endif

            @if ($showAuthorCard)
                @include('theme::partials.article-authors', ['authors' => $page->authors])
            @endif

            @if ($showComments)
                @include('theme::partials.comments-thread', ['comments' => $page->comments])
            @endif
        </article>

        {{-- The sticky half-page ad: wide screens only, in a column of its own, never over the text. --}}
        <aside class="ad-side" aria-label="{{ __('Advertising') }}">
            <div class="sticky top-6">
                @include('theme::partials.ad', ['region' => 'ad-half-page'])
            </div>
        </aside>
    </div>

    @if ($moreRelated !== [])
        @include('theme::partials.article-related', ['entries' => $moreRelated, 'heading' => $relatedHeading, 'category' => $page->kicker])
    @endif
@endsection
