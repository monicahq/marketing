{{--
    A 20x14 flag, for the language menu and for a publication's country. Drawn
    inline rather than encoded into a data URI so it stays crisp and costs no
    extra bytes.

    A flag is decorative here: the language or the country is always named in
    words beside it, because a flag identifies a country and not a language.

    A language is its locale in lowercase, a country its ISO 3166-1 code in
    uppercase. The case matters: `pt` is the Portuguese copy, which is
    Brazilian, and `PT` would be Portugal. A country with no drawing fails the
    build. Emblems are simplified to what reads at this size.

    `edge` adds a hairline over the flag's own edge, which a white flag needs
    on a light page.

    @include('_partials.flag', ['flagLocale' => 'fr'])
    @include('_partials.flag', ['flagLocale' => 'JP', 'edge' => 'outline-1 -outline-offset-1 outline-text/20'])
--}}
@php
    // Plain stripes: across ('h') or down ('v'), its colours in
    // order, `*2` making a stripe twice as wide.
    // An emblem, where there is one, is drawn over them in the switch below.
    $stripes = [
        'AE' => ['h', '#00732f #fff #000'],
        'AT' => ['h', '#c8102e #fff #c8102e'],
        'BE' => ['v', '#000 #fdda24 #ef3340'],
        'CA' => ['v', '#d80621 #fff*2 #d80621'],
        'CO' => ['h', '#fcd116*2 #003893 #ce1126'],
        'EE' => ['h', '#0072ce #000 #fff'],
        'HU' => ['h', '#ce2939 #fff #477050'],
        'ID' => ['h', '#ce1126 #fff'],
        'IE' => ['v', '#169b62 #fff #ff883e'],
        'IN' => ['h', '#ff9933 #fff #138808'],
        'IT' => ['v', '#009246 #fff #ce2b37'],
        'KE' => ['h', '#000*6 #fff #bb0000*6 #fff #006600*6'],
        'KH' => ['h', '#032ea1 #e00025*2 #032ea1'],
        'LT' => ['h', '#fdb913 #006a44 #c1272d'],
        'MT' => ['v', '#fff #cf142b'],
        'MX' => ['v', '#006847 #fff #ce1126'],
        'PE' => ['v', '#d91023 #fff #d91023'],
        'PL' => ['h', '#fff #dc143c'],
        'RO' => ['v', '#002b7f #fcd116 #ce1126'],
        'RS' => ['h', '#c6363c #0c4076 #fff'],
        'SG' => ['h', '#ed2939 #fff'],
        'SI' => ['h', '#fff #005da4 #ed1c24'],
        'SV' => ['h', '#0047ab #fff #0047ab'],
        'VE' => ['h', '#ffcc00 #00247d #cf142b'],
    ][$flagLocale] ?? null;

    // The points of a star centred on x, y. The first tip is up, or at `turn`
    // degrees from there.
    $star = function (float $x, float $y, float $radius, int $tips = 5, float $inner = 0.382, float $turn = 0) {
        $points = [];

        for ($i = 0; $i < $tips * 2; $i++) {
            $angle = deg2rad($turn - 90 + $i * 180 / $tips);
            $length = $i % 2 ? $radius * $inner : $radius;
            $points[] = round($x + $length * cos($angle), 2) . ',' . round($y + $length * sin($angle), 2);
        }

        return implode(' ', $points);
    };
@endphp
<svg
    viewBox="0 0 60 40"
    width="20"
    height="14"
    aria-hidden="true"
    focusable="false"
    class="block flex-none rounded-[2px] shadow-none ring-1 ring-white/15 ring-inset{{ isset($edge) ? ' ' . $edge : '' }}"
>
    @if ($stripes)
        @php
            $bands = array_map(fn ($band) => explode('*', "{$band}*1"), explode(' ', $stripes[1]));
            $unit = ($stripes[0] === 'h' ? 40 : 60) / array_sum(array_column($bands, 1));
            $offset = 0;
        @endphp
        {{-- Each stripe runs to the far edge and the next one covers it, so
             no hairline shows between two of them. --}}
        @foreach ($bands as [$colour, $share])
            <rect {{ $stripes[0] === 'h' ? 'y' : 'x' }}="{{ round($offset, 2) }}" width="60" height="40" fill="{{ $colour }}"></rect>
            @php $offset += $share * $unit; @endphp
        @endforeach
    @endif

    @switch($flagLocale)
        @case('en')
        @case('GB')
            <rect width="60" height="40" fill="#012169"></rect>
            <path d="M0,0 L60,40 M60,0 L0,40" stroke="#fff" stroke-width="8"></path>
            <path d="M0,0 L60,40 M60,0 L0,40" stroke="#c8102e" stroke-width="4"></path>
            <path d="M30,0 V40 M0,20 H60" stroke="#fff" stroke-width="12"></path>
            <path d="M30,0 V40 M0,20 H60" stroke="#c8102e" stroke-width="6"></path>
            @break

        @case('fr')
        @case('FR')
            <rect width="20" height="40" fill="#0055a4"></rect>
            <rect x="20" width="20" height="40" fill="#fff"></rect>
            <rect x="40" width="20" height="40" fill="#ef4135"></rect>
            @break

        @case('de')
        @case('DE')
            <rect width="60" height="13.34" fill="#000"></rect>
            <rect y="13.33" width="60" height="13.34" fill="#dd0000"></rect>
            <rect y="26.66" width="60" height="13.34" fill="#ffce00"></rect>
            @break

        @case('es')
        @case('ES')
            <rect width="60" height="40" fill="#aa151b"></rect>
            <rect y="10" width="60" height="20" fill="#f1bf00"></rect>
            @break

        {{--
            Brazil, because the Portuguese copy is Brazilian. The band across
            the globe is left out: at 20x14 it is a smudge, and the flag is
            decorative anyway.
        --}}
        @case('pt')
        @case('BR')
            <rect width="60" height="40" fill="#009c3b"></rect>
            <polygon points="30,4 56,20 30,36 4,20" fill="#ffdf00"></polygon>
            <circle cx="30" cy="20" r="7" fill="#002776"></circle>
            @break

        @case('nl')
        @case('NL')
            <rect width="60" height="13.34" fill="#ae1c28"></rect>
            <rect y="13.33" width="60" height="13.34" fill="#fff"></rect>
            <rect y="26.66" width="60" height="13.34" fill="#21468b"></rect>
            @break

        {{--
            China, because Simplified is the mainland's script. The four small
            stars keep their official positions and each points at the large
            one, on the flag's own 30x20 grid scaled by two.
        --}}
        @case('zh')
        @case('CN')
            <rect width="60" height="40" fill="#ee1c25"></rect>
            <g fill="#ffff00">
                <polygon points="10,4 11.35,8.15 15.71,8.15 12.18,10.71 13.53,14.85 10,12.29 6.47,14.85 7.82,10.71 4.29,8.15 8.65,8.15"></polygon>
                <polygon points="18.29,5.03 19.24,3.93 18.49,2.69 19.83,3.26 20.78,2.16 20.66,3.61 21.99,4.18 20.58,4.5 20.45,5.95 19.7,4.7"></polygon>
                <polygon points="22.02,8.28 23.32,7.64 23.12,6.2 24.13,7.25 25.44,6.61 24.76,7.89 25.77,8.93 24.34,8.69 23.66,9.97 23.45,8.53"></polygon>
                <polygon points="22.08,13.45 23.53,13.4 23.93,12 24.43,13.37 25.88,13.31 24.73,14.21 25.23,15.57 24.03,14.76 22.88,15.66 23.28,14.26"></polygon>
                <polygon points="18.44,16.75 19.8,17.26 20.71,16.13 20.64,17.58 22,18.09 20.6,18.48 20.53,19.93 19.73,18.71 18.33,19.1 19.24,17.96"></polygon>
            </g>
            @break

        @case('ru')
        @case('RU')
            <rect width="60" height="13.34" fill="#fff"></rect>
            <rect y="13.33" width="60" height="13.34" fill="#0039a6"></rect>
            <rect y="26.66" width="60" height="13.34" fill="#d52b1e"></rect>
            @break

        @case('AE')
            <rect width="15" height="40" fill="#ff0000"></rect>
            @break

        @case('AU')
        @case('NZ')
            <rect width="60" height="40" fill="{{ $flagLocale === 'AU' ? '#00008b' : '#00247d' }}"></rect>
            <svg viewBox="0 0 60 40" width="30" height="20">
                <path d="M0,0 L60,40 M60,0 L0,40" stroke="#fff" stroke-width="8"></path>
                <path d="M0,0 L60,40 M60,0 L0,40" stroke="#c8102e" stroke-width="4"></path>
                <path d="M30,0 V40 M0,20 H60" stroke="#fff" stroke-width="12"></path>
                <path d="M30,0 V40 M0,20 H60" stroke="#c8102e" stroke-width="6"></path>
            </svg>
            @if ($flagLocale === 'AU')
                <g fill="#fff">
                    <polygon points="{{ $star(15, 30, 6, 7, 0.45) }}"></polygon>
                    @foreach ([[45, 33], [37, 18.5], [45, 7.5], [52.5, 15]] as [$x, $y])
                        <polygon points="{{ $star($x, $y, 3.4, 7, 0.45) }}"></polygon>
                    @endforeach
                    <polygon points="{{ $star(48.5, 22, 2) }}"></polygon>
                </g>
            @else
                <g fill="#cc142b" stroke="#fff" stroke-width="1">
                    @foreach ([[45, 33], [37.5, 17.5], [45, 7.5], [52, 15.5]] as [$x, $y])
                        <polygon points="{{ $star($x, $y, 3.6) }}"></polygon>
                    @endforeach
                </g>
            @endif
            @break

        @case('CA')
            <polygon fill="#d80621" points="30,7 32.6,12 35.5,10.6 34.3,17 37.4,14.2 38.2,16 42,15.4 40.6,19.4 42.3,20.4 36.2,25.3 37,27.4 30.8,26.6 31,33 29,33 29.2,26.6 23,27.4 23.8,25.3 17.7,20.4 19.4,19.4 18,15.4 21.8,16 22.6,14.2 25.7,17 24.5,10.6 27.4,12"></polygon>
            @break

        @case('CH')
            <rect width="60" height="40" fill="#da291c"></rect>
            <path d="M30,8 V32 M18,20 H42" stroke="#fff" stroke-width="8"></path>
            @break

        {{-- The island and the two olive branches under it. --}}
        @case('CY')
            <rect width="60" height="40" fill="#fff"></rect>
            <path fill="#d57800" d="M15,20 L18,17.5 L22,17.5 L24,14.5 L32,14 L46,7 L37,15.5 L38,18 L34,19 L29,23.5 L23,24.5 L17,23 Z"></path>
            <path fill="none" stroke="#4e5b31" stroke-width="2.6" stroke-linecap="round" d="M18,28 Q22,33.5 29,33.5 M42,28 Q38,33.5 31,33.5"></path>
            @break

        @case('IL')
            <rect width="60" height="40" fill="#fff"></rect>
            <path d="M0,7 H60 M0,33 H60" stroke="#0038b8" stroke-width="5"></path>
            <path fill="none" stroke="#0038b8" stroke-width="1.6" d="M30,12.6 L36.4,23.7 H23.6 Z M30,27.4 L23.6,16.3 H36.4 Z"></path>
            @break

        @case('IN')
            <circle cx="30" cy="20" r="5" fill="none" stroke="#000080" stroke-width="1.2"></circle>
            <path stroke="#000080" stroke-width="0.6" d="M30,15 V25 M25,20 H35 M26.5,16.5 L33.5,23.5 M33.5,16.5 L26.5,23.5"></path>
            @break

        @case('JP')
            <rect width="60" height="40" fill="#fff"></rect>
            <circle cx="30" cy="20" r="12" fill="#bc002d"></circle>
            @break

        @case('KE')
            <path stroke="#fff" stroke-width="1.6" d="M22,7 L38,33 M38,7 L22,33"></path>
            <ellipse cx="30" cy="20" rx="6.5" ry="12" fill="#bb0000"></ellipse>
            <path fill="#000" d="M25,12.3 Q28.5,20 25,27.7 Q22,20 25,12.3 Z M35,12.3 Q31.5,20 35,27.7 Q38,20 35,12.3 Z"></path>
            <ellipse cx="30" cy="20" rx="1.5" ry="4" fill="#fff"></ellipse>
            @break

        {{-- Angkor Wat, as three towers on a base. --}}
        @case('KH')
            <path fill="#fff" d="M18,29 V26 H20 V20 L22.5,16 L25,20 V22 H27 V17 L30,11.5 L33,17 V22 H35 V20 L37.5,16 L40,20 V26 H42 V29 Z"></path>
            @break

        @case('MA')
            <rect width="60" height="40" fill="#c1272d"></rect>
            <path fill="none" stroke="#006233" stroke-width="2" stroke-linejoin="round" d="M30,10 L35.88,28.09 L20.49,16.91 H39.51 L24.12,28.09 Z"></path>
            @break

        @case('MT')
            <path stroke="#96a0a8" stroke-width="3" d="M8.5,4 V15 M3,9.5 H14"></path>
            @break

        {{-- The eagle, above the wreath's half circle. --}}
        @case('MX')
            <path fill="none" stroke="#3f7d3a" stroke-width="1.6" d="M24,20.5 A6,6 0 0 0 36,20.5"></path>
            <path fill="#8c5a2b" d="M25,19 Q25,13.5 30,13 L33.5,14.5 L31.5,16 Q35.5,18 33,23 L29,24 Z"></path>
            @break

        @case('NO')
            <rect width="60" height="40" fill="#ba0c2f"></rect>
            <path d="M21.5,0 V40 M0,20 H60" stroke="#fff" stroke-width="10"></path>
            <path d="M21.5,0 V40 M0,20 H60" stroke="#00205b" stroke-width="5"></path>
            @break

        {{-- The crowned shield, white on red, towards the hoist. --}}
        @case('RS')
            <path fill="#edb92e" d="M18,9.5 L17,5.5 L19.5,7 L21.5,4.5 L23.5,7 L26,5.5 L25,9.5 Z"></path>
            <path fill="#c6363c" stroke="#fff" stroke-width="1" d="M15.5,10.5 H27.5 V21 Q27.5,27.5 21.5,30 Q15.5,27.5 15.5,21 Z"></path>
            <path fill="#fff" d="M21.5,13 L23,15 L26,14 L25,22 L23,21 L21.5,26.5 L20,21 L18,22 L17,14 L20,15 Z"></path>
            @break

        @case('SE')
            <rect width="60" height="40" fill="#006aa7"></rect>
            <path d="M22.5,0 V40 M0,20 H60" stroke="#fecc00" stroke-width="8"></path>
            @break

        @case('SG')
            <circle cx="13" cy="10" r="7" fill="#fff"></circle>
            <circle cx="16.2" cy="10" r="6.4" fill="#ed2939"></circle>
            <g fill="#fff">
                @foreach ([[19, 5.6], [23.2, 8.6], [21.6, 13.4], [16.4, 13.4], [14.8, 8.6]] as [$x, $y])
                    <polygon points="{{ $star($x, $y, 1.9) }}"></polygon>
                @endforeach
            </g>
            @break

        {{-- Mount Triglav on its shield, which sits across the top two bands. --}}
        @case('SI')
            <path fill="#005da4" stroke="#ed1c24" stroke-width="1" d="M11,6.5 H21 V14 Q21,18.5 16,20.5 Q11,18.5 11,14 Z"></path>
            <path fill="#fff" d="M11.7,15.5 L13.8,12.5 L14.6,13.4 L16,10.5 L17.4,13.4 L18.2,12.5 L20.3,15.5 Q19,18.3 16,19.6 Q13,18.3 11.7,15.5 Z"></path>
            @break

        @case('SV')
            <circle cx="30" cy="20" r="5" fill="none" stroke="#3a7d34" stroke-width="1.6"></circle>
            <polygon points="30,16.6 33,21.8 27,21.8" fill="#f4c430" stroke="#0047ab" stroke-width="0.5"></polygon>
            @break

        @case('TR')
            <rect width="60" height="40" fill="#e30a17"></rect>
            <circle cx="21" cy="20" r="10" fill="#fff"></circle>
            <circle cx="23.6" cy="20" r="8" fill="#e30a17"></circle>
            <polygon points="{{ $star(33.5, 20, 5, 5, 0.382, -90) }}" fill="#fff"></polygon>
            @break

        @case('TW')
            <rect width="60" height="40" fill="#fe0000"></rect>
            <rect width="30" height="20" fill="#000095"></rect>
            <polygon points="{{ $star(15, 10, 7.5, 12, 0.6) }}" fill="#fff"></polygon>
            <circle cx="15" cy="10" r="4.4" fill="#000095"></circle>
            <circle cx="15" cy="10" r="3.7" fill="#fff"></circle>
            @break

        {{-- Fifty stars are a grey blur at this size, so there are twelve. --}}
        @case('US')
            <rect width="60" height="40" fill="#fff"></rect>
            @for ($i = 0; $i < 7; $i++)
                <rect y="{{ round($i * 80 / 13, 2) }}" width="60" height="3.08" fill="#b22234"></rect>
            @endfor
            <rect width="26" height="21.54" fill="#3c3b6e"></rect>
            <g fill="#fff">
                @foreach ([4.5, 10.8, 17] as $y)
                    @foreach ([4, 10, 16, 22] as $x)
                        <polygon points="{{ $star($x, $y, 2.3) }}"></polygon>
                    @endforeach
                @endforeach
            </g>
            @break

        @case('VE')
            <g fill="#fff">
                @for ($i = 0; $i < 8; $i++)
                    @php $angle = deg2rad(200 + $i * 20); @endphp
                    <polygon points="{{ $star(30 + 11 * cos($angle), 28 + 11 * sin($angle), 1.7) }}"></polygon>
                @endfor
            </g>
            @break

        @default
            @if (! $stripes)
                @php throw new Exception("No flag is drawn for [{$flagLocale}]. Add it to _partials/flag.blade.php."); @endphp
            @endif
    @endswitch
</svg>
