{{--
    Causerie: notfound. Page not found: the big "404", the one h1, a search form, the way home and the
    site's sections as chips. Core keeps the response status at 404.

    Takes $page, a NotFoundView (only ->path, which is not printed) and reads the primary navigation for the section
    chips.

    Under them, the stories an editor recommends (the discovery-stories region), or else the newest four.

    @package causerie
    @since   0.2.0
--}}
@extends('theme::layouts.base')

@section('template', 'notfound')

@section('causerie-discovery')
    <x-teme::region name="discovery-stories" />
@endsection

@section('main')
    <section class="py-12 lg:py-16 grid lg:grid-cols-[minmax(0,1fr)_auto] gap-x-12 gap-y-8 items-center">
        <div>
            <p class="kicker">{{ __('Page not found') }}</p>
            <h1 class="hed hed-page mt-3">{{ __('That page has moved, or it was never here') }}</h1>
            <p class="deck text-[1.1875rem] mt-4 max-w-[36rem]">{{ __('The link may be out of date or mistyped. Search for the story you wanted, or start again from the front page.') }}</p>

            @include('theme::partials.listing-search-form', ['id' => 'notfound-term', 'class' => 'mt-7 max-w-[36rem]'])

                <div class="flex flex-wrap items-center gap-2 mt-6">
                    <a href="{{ $language->home ?? $site->url }}" class="btn btn-line">@include('theme::icons.arrow-left', ['class' => 'text-base']){{ __('Go to the home page') }}</a>
                    @include('theme::partials.listing-sections')
                </div>
        </div>

        <p class="order-first lg:order-none font-display font-extrabold [font-stretch:75%] leading-[.8] tracking-[-.04em] text-rail text-[clamp(6.5rem,2rem+17vw,15rem)] lg:pe-2" aria-hidden="true">404</p>
    </section>
    @if (str_contains($__env->yieldContent('causerie-discovery'), 'class="fp-item"'))
        <div class="region-discovery-stories pb-16">@yield('causerie-discovery')</div>
    @elseif (($page->latest ?? []) !== [])
        <section class="pb-16" aria-labelledby="notfound-latest">
            <h2 id="notfound-latest" class="hed hed-lg border-t border-ink pt-5">{{ __('Latest stories') }}</h2>
            <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-x-6 gap-y-6 sm:gap-y-10 mt-7">
                @foreach (array_slice($page->latest, 0, 4) as $item)
                    @include('theme::partials.card', ['item' => $item, 'showMinutes' => true])
                @endforeach
            </div>
        </section>
    @endif
@endsection
