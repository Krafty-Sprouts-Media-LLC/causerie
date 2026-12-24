{{--
    The "Read next" strip after the body: one related story with its authors and an optional reason. Takes $entry (one of
    the article's related: ['item' => ListingItem, 'reason' => string]). The article draws it only while its
    show_read_next setting is on (it reads that one, since it also decides which stories the other blocks list).

    Settings this partial reads (once, below; the default is the drawing's):
      read_next_reason  on/off, off  append the recommendation reason below the headline

    @package causerie
    @since   0.2.0
--}}
@php
    $next = $entry['item'];
    $showReason = (bool) ($themeSettings['read_next_reason'] ?? false);
    $details = array_map(static fn (object $author): string => $author->name, $next->authors);
    if ($showReason && ($entry['reason'] ?? '') !== '') {
        $details[] = $entry['reason'];
    }
@endphp
<article class="story grid grid-cols-[6.5rem_minmax(0,1fr)] sm:grid-cols-[11rem_minmax(0,1fr)] gap-4 sm:gap-6 items-center bg-surface rounded-[var(--radius-box)] p-3 sm:p-4">
    @if ($next->image !== null)
        <div class="media aspect-[4/3]"><x-teme::image :id="$next->image->id" context="thumb" :decorative="true" /></div>
    @else
        <div class="media aspect-[4/3]" aria-hidden="true"></div>
    @endif
    <div class="pr-2">
        <p class="kicker">{{ __('Read next') }}</p>
        <h2 class="hed hed-md sm:text-[1.5rem] mt-1.5"><a href="{{ $next->url }}">{{ $next->title }}</a></h2>
        @if ($details !== [])
            <p class="meta mt-2">{{ implode(' · ', $details) }}</p>
        @endif
    </div>
</article>
