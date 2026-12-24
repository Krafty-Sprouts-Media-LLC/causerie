{{--
    Share buttons: each a plain link built from the page's address and title, and a button that copies the address
    (hidden without JavaScript). Which ones is the site's choice.

    Takes $page (ArticleView) and optionally $label (a line before the buttons) and $class. The article draws this
    twice: at the byline with no $label, and after the tags with one.

    @package causerie
    @since   0.2.0
--}}
@php
    $address = str_starts_with($page->url, 'http') ? $page->url : url($page->url);
    $encodedUrl = rawurlencode($address);
    $encodedTitle = rawurlencode($page->title);

    // The setting, whether it is on by default, the link, its name, the icon, and whether it opens a new tab.
    $networks = [
        ['share_facebook', true, 'https://www.facebook.com/sharer/sharer.php?u='.$encodedUrl, __('Share on Facebook'), 'facebook-logo', true],
        ['share_x', true, 'https://x.com/intent/post?url='.$encodedUrl.'&text='.$encodedTitle, __('Share on X'), 'x-logo', true],
        ['share_pinterest', false, 'https://www.pinterest.com/pin/create/button/?url='.$encodedUrl.'&description='.$encodedTitle, __('Share on Pinterest'), 'pinterest-logo', true],
        ['share_linkedin', false, 'https://www.linkedin.com/sharing/share-offsite/?url='.$encodedUrl, __('Share on LinkedIn'), 'linkedin-logo', true],
        ['share_whatsapp', false, 'https://api.whatsapp.com/send?text='.$encodedTitle.'%20'.$encodedUrl, __('Share on WhatsApp'), 'whatsapp-logo', true],
        ['share_telegram', false, 'https://t.me/share/url?url='.$encodedUrl.'&text='.$encodedTitle, __('Share on Telegram'), 'telegram-logo', true],
        ['share_reddit', false, 'https://www.reddit.com/submit?url='.$encodedUrl.'&title='.$encodedTitle, __('Share on Reddit'), 'reddit-logo', true],
        ['share_email', true, 'mailto:?subject='.$encodedTitle.'&body='.$encodedUrl, __('Share by email'), 'envelope-simple', false],
    ];
    $links = array_filter($networks, fn (array $network): bool => (bool) ($themeSettings[$network[0]] ?? $network[1]));
    $copy = (bool) ($themeSettings['share_copy'] ?? true);
@endphp
@if ($links !== [] || $copy)
    <div class="share-row {{ $class ?? '' }}">
        @if (($label ?? '') !== '')
            <span class="meta font-bold text-ink me-1.5">{{ $label }}</span>
        @endif
        @foreach ($links as [, , $href, $name, $icon, $newTab])
            <a href="{{ $href }}"@if ($newTab) target="_blank" rel="noopener"@endif class="icon-btn shadow-[inset_0_0_0_1.5px_var(--color-rule)] hover:bg-ink hover:text-white hover:shadow-none" aria-label="{{ $name }}">@include('theme::icons.'.$icon)</a>
        @endforeach
        @if ($copy)
            <button type="button" class="chip" data-copy="{{ $address }}" data-needs-js aria-live="polite">
                <span data-copy-idle class="inline-flex items-center gap-1.5">@include('theme::icons.link', ['class' => 'text-base']){{ __('Copy link') }}</span>
                <span data-copy-done hidden class="inline-flex items-center gap-1.5">@include('theme::icons.check', ['class' => 'text-base']){{ __('Link copied') }}</span>
            </button>
        @endif
    </div>
@endif
