{{--
    The header below 1024px: a menu button, the wordmark and a search button. The menu holds the same nav as the
    rail. The search button is a plain link to the search page without the script.

    Takes $newsletterBand (bool): whether the footer has its newsletter band, for the button that goes to it.

    @package causerie
    @since   0.2.0
--}}
<header class="on-rail lg:hidden sticky top-0 z-40 bg-rail text-white @include('theme::partials.pattern', ['area' => 'phone_header', 'mode' => 'class'])">
    <div class="px-2 h-14 flex items-center justify-between">
        <button type="button" class="icon-btn" data-fold-button data-menu-button data-needs-js aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('Sections menu') }}">
            <span class="when-shut">@include('theme::icons.list', ['class' => 'text-xl'])</span>
            <span class="when-open">@include('theme::icons.x', ['class' => 'text-xl'])</span>
        </button>
        @include('theme::partials.wordmark', ['class' => 'text-[1.875rem]'])
        <a href="{{ $language->home ?? $site->url }}?s=" class="icon-btn" data-search-open aria-label="{{ __('Search') }}">
            @include('theme::icons.magnifying-glass', ['class' => 'text-xl'])
        </a>
    </div>
    <nav id="mobile-menu" data-fold="shut" class="px-3 pb-4 pt-1 max-h-[75vh] overflow-y-auto border-t border-white/20" aria-label="{{ __('Sections') }}">
        @include('theme::partials.nav-sections', ['mobile' => true])
        @if ($newsletterBand)
            <a href="#newsletter" class="btn btn-white w-full mt-3" data-menu-close>{{ __('Get our newsletter') }}</a>
        @endif
    </nav>
</header>
