{{--
    The site's name set as the wordmark, a link home. Takes $class for its size. Never a heading: the page's one h1
    belongs to the page.

    @package causerie
    @since   0.2.0
--}}
<a href="{{ $language->home ?? $site->url }}" class="wordmark {{ $class ?? 'block' }}" aria-label="{{ __(':site home', ['site' => $site->name]) }}">{{ $site->name }}</a>
