{{--
    The rail, on screens from 1024px: the wordmark and tagline, search, the one nav, and the sign-up and social
    links. On an article it also holds the "In this story" list (the page's `toc` section).

    Takes $newsletterBand (bool): whether the footer has its newsletter band, for the button that goes to it.

    @package causerie
    @since   0.2.0
--}}
<aside class="on-rail fixed inset-y-0 start-0 z-40 hidden lg:flex flex-col w-[17rem] bg-rail text-white rail-scroll overflow-y-auto @include('theme::partials.pattern', ['area' => 'rail', 'mode' => 'class'])" aria-label="{{ __('Site') }}">
    <div class="px-6 pt-7">
        @include('theme::partials.wordmark', ['class' => 'block'])
        @if ($site->tagline !== '')
            <p class="text-[.875rem] font-medium text-white/75 mt-2">{{ $site->tagline }}</p>
        @endif
    </div>

    <div class="px-4 mt-6">
        <a href="{{ $language->home ?? $site->url }}?s=" class="rail-search" data-search-open>
            @include('theme::icons.magnifying-glass', ['class' => 'text-base'])
            {{ __('Search') }}<kbd data-needs-js aria-hidden="true">/</kbd>
        </a>
    </div>

    @hasSection('toc')
        @yield('toc')
    @endif

    <nav class="px-4 mt-7 flex-1" aria-label="{{ __('Sections') }}">
        <p class="rail-label px-2 mb-2">{{ __('Sections') }}</p>
        @include('theme::partials.nav-sections', ['mobile' => false])
    </nav>

    <div class="px-4 pb-4 pt-6">
        @if ($newsletterBand)
            <a href="#newsletter" class="btn btn-white w-full">{{ __('Get our newsletter') }}</a>
        @endif
        @include('theme::partials.social-links', ['class' => $newsletterBand ? 'mt-3' : ''])
    </div>
</aside>
