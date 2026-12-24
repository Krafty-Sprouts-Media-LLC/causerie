{{--
    Causerie: the frame of every page. Core's document, then the page shell (rail, small-screen header, canvas, search
    panel, back to top). A page fills these sections:
      - template   the kind of page, written on <main> as data-template (home, article, page, archive, ...)
      - main       the page's one <main>, its content (required)
      - before     what sits above <main>, inside the canvas (the top stories strip, an advertisement)
      - toc        the "In this story" list in the rail, an article only
      - progress   the reading bar, an article only

    @package causerie
    @since   0.2.0
--}}
@php
    $newsletterEnabled = (bool) ($themeSettings['show_newsletter'] ?? true);
@endphp
<x-teme::document>
    @if ($newsletterEnabled)
        @section('causerie-newsletter-slot')
            <x-teme::region name="newsletter" />
        @endsection
    @endif
    @php
        $newsletterBand = trim($__env->yieldContent('causerie-newsletter-slot')) !== '';
    @endphp
    <div @include('theme::partials.pattern', ['area' => 'shell', 'mode' => 'style'])>
        <div data-top class="absolute top-0 h-[70vh] w-px pointer-events-none" aria-hidden="true"></div>

        @yield('progress')

        @include('theme::partials.rail', ['newsletterBand' => $newsletterBand])
        @include('theme::partials.top-bar')
        @include('theme::partials.mobile-header', ['newsletterBand' => $newsletterBand])

        <div class="lg:ms-[17rem]">
            @yield('before')

            <main id="main" class="@yield('main-class', 'wrap')" tabindex="-1" data-template="@yield('template')">
                @yield('main')
            </main>

            @include('theme::partials.footer', ['newsletterBand' => $newsletterBand])
        </div>

        @include('theme::partials.search-panel')

        <button type="button" data-to-top hidden
                class="btn fixed z-30 bottom-5 end-5 w-12 h-12 p-0 text-lg bg-ink hover:bg-rail shadow-[0_0_0_2px_#fff]"
                aria-label="{{ __('Back to top') }}">
            @include('theme::icons.arrow-up')
        </button>
    </div>
</x-teme::document>
