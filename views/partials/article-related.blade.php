{{--
    The "Keep reading" row under the article: the related stories as cards, with a link to the article's category.
    Takes $entries (a list of ['item' => ListingItem, 'reason' => string]), $heading, and $category (the article's
    TermLink, or null). The article draws it only while its show_related setting is on.

    Settings this partial reads (once, below; the default is the drawing's):
      related_more_link  on/off, on  the "All [section]" link at the right of the heading

    @package causerie
    @since   0.2.0
--}}
@php
    $showMoreLink = (bool) ($themeSettings['related_more_link'] ?? true);
@endphp
<section class="wrap pt-8 pb-16" aria-labelledby="related-title">
    <div class="flex items-baseline justify-between gap-4 border-t border-ink pt-5">
        <h2 id="related-title" class="hed hed-lg">{{ $heading }}</h2>
        @if ($showMoreLink && $category !== null)
            <a href="{{ $category->url }}" class="text-link text-sm">{{ __('All :name', ['name' => $category->name]) }}@include('theme::icons.arrow-right')</a>
        @endif
    </div>
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-x-6 gap-y-6 sm:gap-y-10 mt-7">
        @foreach ($entries as $entry)
            @include('theme::partials.card', ['item' => $entry['item'], 'level' => 3, 'context' => 'card'])
        @endforeach
    </div>
</section>
