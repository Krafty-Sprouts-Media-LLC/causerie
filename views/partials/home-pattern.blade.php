{{--
    Causerie: the icon pattern for the home page's long read. A thin wrapper around the shared partial
    (partials/pattern.blade.php), which builds the tile: this one prints the bare CSS value of --causerie-pattern (the
    pages put it on a solid area carrying the `.patterned` class), or nothing when the pattern is off.

    Takes (all optional; what is left out is the pattern's default, not the site's setting):
      $pattern    none (off), sections, pets, home or food: the set of seven icons the tile is made of
      $strength   subtle, medium or bold: how visible the icons are
      $accent     a #rrggbb colour: one icon in seven takes it (white and accent); empty keeps every icon white

    @package causerie
    @since   0.2.0
--}}
@include('theme::partials.pattern', [
    'area' => 'long_read',
    'mode' => 'value',
    'patternOverrides' => [
        'pattern' => $pattern ?? 'none',
        'pattern_strength' => $strength ?? 'subtle',
        'pattern_accent' => $accent ?? '',
    ],
])