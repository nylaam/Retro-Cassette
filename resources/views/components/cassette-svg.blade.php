{{-- Kaset SVG. Mode statis (server) atau live=true: ikut variabel Alpine `shell` dan `shortTitle` dari parent x-data. --}}
@props(['color' => 'teal', 'title' => '', 'live' => false, 'reels' => false])
@php
    $warna = ['teal' => '#28645d', 'purple' => '#82719b', 'gold' => '#d4a440', 'mustard' => '#d4a440', 'coral' => '#ce543d'];
    $shell = $warna[$color] ?? $warna['teal'];
    $judul = mb_strlen($title) > 22 ? mb_substr($title, 0, 21).'…' : $title;
@endphp
<svg viewBox="0 0 320 200" class="w-full" role="img" aria-label="Kaset {{ $title }}">
    <rect x="1" y="1" width="318" height="198" rx="12" fill="{{ $shell }}" @if($live) :fill="shell" @endif stroke="#292c27" stroke-width="2" />
    <rect x="14" y="13" width="288" height="126" rx="8" fill="#fffcf5" />
    <path d="M20 128 L300 128" stroke="#d5cdbb" stroke-width="1" stroke-dasharray="3 3" />
    <rect x="14" y="13" width="288" height="10" rx="3" fill="{{ $shell }}" @if($live) :fill="shell" @endif />
    <text x="27" y="38" font-family="'DM Mono', monospace" font-weight="700" font-size="10" fill="#292c27">RVC / MIXTAPE</text>
    <text x="271" y="39" font-family="'DM Mono', monospace" font-weight="700" font-size="13" fill="#292c27">A</text>
    <text x="27" y="74" font-family="Caveat, cursive" font-weight="700" font-size="28" fill="#292c27" @if($live) x-text="shortTitle" @endif>{{ $judul }}</text>
    <rect x="56" y="86" width="204" height="41" rx="20" fill="#292c27" />
    @foreach ([83, 233] as $x)
        {{-- Reel: dengan reels=true ikut berputar saat variabel Alpine `playing` bernilai true --}}
        <g @if($reels) :class="playing ? 'reel-spin' : ''" @endif>
            <circle cx="{{ $x }}" cy="106" r="17" fill="#eae3d2" />
            @foreach ([0, 120, 240] as $sudut)
                <line x1="{{ $x }}" y1="106" x2="{{ round($x + 14 * sin(deg2rad($sudut)), 2) }}" y2="{{ round(106 - 14 * cos(deg2rad($sudut)), 2) }}" stroke="#bdb39c" stroke-width="2.5" stroke-linecap="round" />
            @endforeach
            <circle cx="{{ $x }}" cy="106" r="7" fill="#292c27" />
        </g>
    @endforeach
    <rect x="124" y="96" width="68" height="20" rx="4" fill="#65675c" />
    @foreach ([130, 140, 150, 160, 170, 180] as $x)
        <rect x="{{ $x }}" y="99" width="2" height="14" fill="#eae3d2" />
    @endforeach
    <rect x="75" y="151" width="166" height="36" rx="8" fill="#292c27" />
    <circle cx="94" cy="168" r="4" fill="#eae3d2" />
    <circle cx="222" cy="168" r="4" fill="#eae3d2" />
    <rect x="16" y="157" width="53" height="27" rx="4" fill="#fffcf5" />
    <text x="20" y="175" font-family="'DM Mono', monospace" font-weight="700" font-size="12" fill="#292c27">C—60</text>
    @foreach ([[8, 8], [307, 8], [8, 187], [307, 187]] as [$cx, $cy])
        <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3" fill="#292c27" />
    @endforeach
</svg>
