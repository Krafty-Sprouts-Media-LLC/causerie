{{--
    The breadcrumb trail, given $crumbs (a list of Crumb, or null when the theme draws none). The last step is the
    page itself and is not a link. Under $above, true for an article, that step is left out, since the headline is right
    below, and the section before it carries the brand colour. Nothing for fewer than two steps.

    @package causerie
    @since   0.2.0
--}}
@if (is_array($crumbs ?? null) && count($crumbs) > 1)
    @php
        $above = $above ?? false;
        $steps = $above ? array_slice($crumbs, 0, -1) : $crumbs;
    @endphp
    <nav aria-label="{{ __('Breadcrumb') }}">
        <ol class="flex flex-wrap items-center gap-x-2 text-[.8125rem] font-semibold text-muted">
            @foreach ($steps as $crumb)
                <li>@if ($loop->last && ! $above)<span aria-current="page" class="text-ink">{{ $crumb->name }}</span>@else<a href="{{ $crumb->url }}" class="{{ $loop->last ? 'text-rail' : 'hover:text-ink' }} hover:underline underline-offset-4">{{ $crumb->name }}</a>@endif</li>
                @if (! $loop->last)<li aria-hidden="true">/</li>@endif
            @endforeach
        </ol>
    </nav>
@endif
