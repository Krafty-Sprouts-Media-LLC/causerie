{{--
    The footer: the newsletter band (the `newsletter` region, which an editor fills with a sign-up form from a
    Custom HTML card, and which is left out while it is empty), then the site's name and tagline with the `footer`
    menu, then the copyright. It never repeats the rail's sections or the top bar's sister sites.

    Takes $newsletterBand (bool): whether the band is drawn.

    @package causerie
    @since   0.2.0
--}}
@php
    $newsletterHeading = __('Never miss a story.');
    $newsletterText = __('The best stories of the week, picked by an editor and sent once. You can leave in one click.');
    $footerBlurb = $site->tagline;
    $company = $navigation['footer'] ?? [];
@endphp
<footer class="bg-ink text-white @include('theme::partials.pattern', ['area' => 'footer', 'mode' => 'class'])">
    @if ($newsletterBand)
    <div id="newsletter" class="newsletter-band wrap py-14 lg:py-16 grid lg:grid-cols-[minmax(0,1fr)_minmax(0,27rem)] gap-x-16 gap-y-8 items-end scroll-mt-16">
        <div>
            <h2 class="hed hed-page">{{ $newsletterHeading }}</h2>
            <p class="deck text-white/80 text-[1.125rem] mt-4 max-w-[34rem]">{{ $newsletterText }}</p>
        </div>
        <div class="newsletter-slot">@yield('causerie-newsletter-slot')</div>
    </div>
    @endif

    <div class="{{ $newsletterBand ? 'border-t border-white/15' : '' }}">
        <div class="wrap py-10 grid sm:grid-cols-[minmax(0,1.4fr)_minmax(0,2fr)] gap-x-12 gap-y-8 text-[.9375rem]">
            <div>
                <p class="wordmark text-[2.25rem]">{{ $site->name }}</p>
                @if ($footerBlurb !== '')
                    <p class="text-white/70 leading-relaxed mt-3 max-w-xs">{{ $footerBlurb }}</p>
                @endif
            </div>
            @if ($company !== [])
                <nav aria-label="{{ __('Company') }}">
                    <p class="rail-label mb-3.5">{{ __('Company') }}</p>
                    <ul class="grid lg:grid-cols-2 gap-x-10 gap-y-2.5 font-medium">
                        @foreach ($company as $item)
                            <li>@if ($item['url'] !== null)<a href="{{ $item['url'] }}" class="hover:underline underline-offset-4"@if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a>@else{{ $item['label'] }}@endif</li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="wrap py-5 text-[.8125rem] text-white/60">© {{ $site->year }} {{ $site->name }}. {{ __('All rights reserved.') }}</div>
    </div>
</footer>
