{{--
    The body core built, in a .prose block, and the rail's "In this story" list.

    An article's body also holds the first in-article ad, after its fourth block when it has eight or more, and one
    related story, after its second when it has three or more; in a shorter body both come after it. The body is
    only ever cut right after one of Teme's own blocks, found by its exact text, so nothing here reads or rewrites
    the HTML. A block that can't be found leaves the body whole.

    Takes $html, and optionally $headings (Teme's list, for the contents), $blocks (Teme's list; without it there is no
    ad and no related story) and $inline (a related entry, or null).

    @package causerie
    @since   0.2.0
--}}
@php
    $inline = $inline ?? null;
    $blocks = $blocks ?? null;

    // What goes into the body, and after which block. Both in reading order.
    $wanted = array_filter([
        'inline' => $inline === null ? null : (count($blocks ?? []) >= 3 ? 2 : 0),
        'ad' => $blocks === null ? null : (count($blocks) >= 8 ? 4 : 0),
    ], fn (?int $after): bool => $after !== null);

    $cuts = [];
    if (max([0, ...array_values($wanted)]) > 0) {
        $at = 0;
        foreach (array_values($blocks) as $index => $block) {
            $found = $block->html === '' ? false : strpos($html, $block->html, $at);
            if ($found === false) {
                $cuts = [];
                break;
            }
            $at = $found + strlen($block->html);
            $cuts[$index + 1] = $at;
        }
    }

    $pieces = [];
    $atEnd = [];
    $from = 0;
    foreach ($wanted as $kind => $after) {
        if (! isset($cuts[$after])) {
            $atEnd[] = $kind;

            continue;
        }
        $pieces[] = ['html' => substr($html, $from, $cuts[$after] - $from), 'then' => [$kind]];
        $from = $cuts[$after];
    }
    $pieces[] = ['html' => substr($html, $from), 'then' => $atEnd];

    $contents = array_values(array_filter($headings ?? [], fn (array $heading): bool => $heading['level'] === 2 && $heading['id'] !== '' && $heading['text'] !== ''));
@endphp
@foreach ($pieces as $piece)
    <div class="{{ $loop->first ? 'prose prose-lede' : 'prose prose-cont' }}">{!! $piece['html'] !!}</div>
    @foreach ($piece['then'] as $kind)
        @if ($kind === 'inline')
            @include('theme::partials.article-inline-related', ['entry' => $inline])
        @else
            @include('theme::partials.ad', ['region' => 'ad-in-article', 'class' => 'my-10'])
        @endif
    @endforeach
@endforeach
@if (count($contents) > 1)
    {{-- The rail is drawn from the layout once the page is, so it can be filled from here. --}}
    @section('toc')
        <nav class="px-6 mt-7" aria-label="{{ __('In this story') }}">
            <p class="rail-label mb-2.5">{{ __('In this story') }}</p>
            @foreach ($contents as $heading)
                <a href="#{{ $heading['id'] }}" class="toc-link" data-toc-link aria-current="false">{{ $heading['text'] }}</a>
            @endforeach
        </nav>
    @endsection
@endif
