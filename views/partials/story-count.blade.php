{{--
    "32 stories", the number written the page's way. Takes $count (int, or null when Teme doesn't count them, and then
    nothing is drawn) and optionally $class.

    @package causerie
    @since   0.2.0
--}}
@if (($count ?? null) !== null && $count > 0)
    <p class="meta {{ $class ?? '' }}">{{ trans_choice(':count story|:count stories', $count, ['count' => \Illuminate\Support\Number::format($count, locale: app()->getLocale())]) }}</p>
@endif
