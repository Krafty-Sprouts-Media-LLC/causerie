{{--
    An article's byline row: the lead author's initials, "By" and the names, then one date and the reading time,
    with the share buttons at the end. Takes $page (ArticleView), $showReadingTime and $showShare (both read by
    the article). Nothing at all when every part is off, so no empty bordered band is left.

    @package causerie
    @since   0.2.0
--}}
@php
    $authors = $page->authors;
    $showAvatar = $authors !== [];
    $showNames = $authors !== [];
    $showUpdated = (bool) ($themeSettings['show_updated_date'] ?? true);

    // Core gives an update from a day after publishing.
    $isUpdated = $showUpdated && $page->updatedText !== null && $page->updated !== null;

    // The dated line's parts, in order, joined with a dot.
    $facts = [];
    if ($isUpdated) {
        $facts[] = '<time datetime="'.e($page->updated->format(DATE_ATOM)).'">'.e(__('Updated :date', ['date' => $page->updatedText])).'</time>';
    } else {
        $facts[] = '<time datetime="'.e($page->published->format(DATE_ATOM)).'">'.e(__('Published :date', ['date' => $page->publishedText])).'</time>';
    }
    if ($showReadingTime) {
        $facts[] = e(trans_choice(':count min read', $page->readingMinutes, ['count' => $page->readingMinutes]));
    }
    $hasDetails = $showAvatar || $showNames || $facts !== [];
@endphp
@if ($hasDetails || $showShare)
<div class="mt-7 flex flex-col sm:flex-row sm:items-center justify-between gap-5 border-y border-rule py-4">
    @if ($hasDetails)
        <div class="flex items-center gap-3.5">
            @if ($showAvatar)
                @include('theme::partials.article-avatar', ['name' => $authors[0]->name, 'picture' => $authors[0]->picture ?? null, 'class' => 'w-[3.25rem] h-[3.25rem] text-lg'])
            @endif
            <div>
                @if ($showNames)
                    <p class="text-[.9375rem] font-bold">{{ __('By') }}
                        @foreach ($authors as $author)
                            @if ($author->url !== '')<a href="{{ $author->url }}" rel="author" class="text-rail hover:underline underline-offset-4"><bdi>{{ $author->name }}</bdi></a>@else<bdi>{{ $author->name }}</bdi>@endif{{ $loop->last ? '' : ($loop->remaining === 1 ? ' '.__('and').' ' : ', ') }}
                        @endforeach
                    </p>
                @endif
                @if ($facts !== [])
                    <p class="meta{{ $showNames ? ' mt-0.5' : '' }}">{!! implode(' · ', $facts) !!}</p>
                @endif
            </div>
        </div>
    @endif
    @if ($showShare)
        @include('theme::partials.article-share', ['page' => $page])
    @endif
</div>
@endif
