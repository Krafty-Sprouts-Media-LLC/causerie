{{--
    The search panel over the page: one plain GET form to the site's search, opened by the search buttons or "/".
    Without the script the buttons are links to the search page.

    @package causerie
    @since   0.2.0
--}}
<dialog data-search-panel class="search-panel" aria-label="{{ __('Search :site', ['site' => $site->name]) }}">
    <div>
        <form action="{{ $language->home ?? $site->url }}" method="get" role="search" class="flex items-center gap-3 px-5 border-b border-rule">
            @include('theme::icons.magnifying-glass', ['class' => 'text-xl text-muted'])
            <label for="search-panel-q" class="sr-only">{{ __('Search stories') }}</label>
            <input id="search-panel-q" name="s" type="search" autocomplete="off" autofocus placeholder="{{ __('Search stories, sections and writers') }}" class="flex-1 min-w-0 py-5 text-lg font-medium bg-transparent outline-none placeholder:text-muted">
            <button type="submit" class="btn py-2.5 px-4 text-sm">{{ __('Search') }}</button>
            <button type="button" class="chip min-h-0 py-1.5 px-2.5 text-xs" data-search-close aria-label="{{ __('Close search (Esc)') }}">Esc</button>
        </form>
        <p class="px-5 py-3.5 bg-surface meta">{{ __('Press Enter to see every result') }}</p>
    </div>
</dialog>
