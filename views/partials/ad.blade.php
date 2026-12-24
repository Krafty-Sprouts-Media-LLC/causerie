{{--
    An advertisement slot: a region an editor fills with a Custom HTML card, under an "Advertisement"
    label. The whole slot, label included, hides itself while the region is empty (see .ad-slot in chrome.css),
    so no page ever shows a label over nothing.

    Takes $region (the region's slug from the manifest) and optionally $class for spacing.

    @package causerie
    @since   0.2.0
--}}
<div class="ad-slot {{ $class ?? '' }}">
    <p class="ad-label">{{ __('Advertisement') }}</p>
    <div class="ad-body"><x-teme::region :name="$region" /></div>
</div>
