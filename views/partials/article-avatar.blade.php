{{--
    A person's picture in a circle: theirs when Teme has one, else their initials. Takes $name, $class (the size and type
    size, such as "w-[3.25rem] h-[3.25rem] text-lg") and optionally $picture (Teme's ['url' =>, 'alt' =>]). It always
    stands beside the name, so it is decoration.

    @package causerie
    @since   0.2.0
--}}
@if (($picture ?? null) !== null)
    <img src="{{ $picture['url'] }}" alt="" loading="lazy" decoding="async" class="shrink-0 rounded-full object-cover bg-surface {{ $class ?? 'w-11 h-11' }}">
@else
    @php
        $letters = '';
        foreach (array_slice(preg_split('/\s+/u', trim($name ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 2) as $word) {
            $letters .= mb_strtoupper(mb_substr($word, 0, 1));
        }
    @endphp
    <span class="grid place-items-center shrink-0 rounded-full bg-rail text-white font-display font-extrabold {{ $class ?? 'w-11 h-11' }}" aria-hidden="true">{{ $letters }}</span>
@endif
