{{--
    The "Read next" strip after the body: one related story. Takes $entry (one of
    the article's related: ['item' => ListingItem, 'reason' => string]). The article draws it only while its
    show_read_next setting is on (it reads that one, since it also decides which stories the other blocks list).

    @package causerie
    @since   0.2.0
--}}
@php
    $next = $entry['item'];
    $minutes = ($themeSettings['show_reading_time'] ?? true) ? ($next->readingMinutes ?? null) : null;
@endphp
<article class="story grid grid-cols-[6.5rem_minmax(0,1fr)] sm:grid-cols-[11rem_minmax(0,1fr)] gap-4 sm:gap-6 items-center bg-surface rounded-[var(--radius-box)] p-3 sm:p-4">
    @if ($next->image !== null)
        <div class="media aspect-[4/3]"><x-teme::image :id="$next->image->id" context="thumb" :decorative="true" /></div>
    @else
        <div class="media aspect-[4/3]" aria-hidden="true"></div>
    @endif
    <div class="pe-2">
        <p class="kicker">{{ __('Read next') }}</p>
        <h2 class="hed hed-md sm:text-[1.5rem] mt-1.5"><a href="{{ $next->url }}">{{ $next->title }}</a></h2>
        <p class="meta mt-2">@include('theme::partials.byline', ['authors' => $next->authors, 'publishedText' => $next->publishedText, 'published' => $next->published, 'readingMinutes' => $minutes])</p>
    </div>
</article>
