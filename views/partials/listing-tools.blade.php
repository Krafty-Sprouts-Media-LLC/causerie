{{--
    What a reader may change on a list: the order, when the site offers more than one, as links; and grid or list, where
    $layouts is true. Takes $sorts (Teme's $page->sorts, or null) and optionally $layouts. Nothing when there is neither.

    @package causerie
    @since   0.2.0
--}}
@php
    $options = $sorts['options'] ?? [];
    $layouts = ($layouts ?? false) && ($themeSettings['show_layout_toggle'] ?? true);
@endphp
@if (count($options) > 1 || $layouts)
    <div class="flex flex-wrap items-center gap-2.5">
        @if (count($options) > 1)
            <nav class="seg max-w-full overflow-x-auto" aria-label="{{ __('Sort stories') }}">
                @foreach ($options as $option)
                    <a href="{{ $option['url'] }}" class="whitespace-nowrap" rel="nofollow"@if ($option['current']) aria-current="true"@endif>{{ $option['label'] }}</a>
                @endforeach
            </nav>
        @endif
        @if ($layouts)
            <div class="seg hidden sm:inline-flex" role="group" aria-label="{{ __('Layout') }}" data-needs-js>
                <button type="button" aria-pressed="true" data-view="grid" aria-label="{{ __('Grid layout') }}">@include('theme::icons.squares-four', ['class' => 'text-base'])</button>
                <button type="button" aria-pressed="false" data-view="list" aria-label="{{ __('List layout') }}">@include('theme::icons.rows', ['class' => 'text-base'])</button>
            </div>
        @endif
    </div>
@endif
