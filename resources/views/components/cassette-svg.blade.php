{{--
  Kaset SVG (komponen inti desain).
  - Statis: <x-cassette-svg color="coral" title="Judul" />
  - live=true: ikut variabel Alpine `shell` (hex warna) dan `shortTitle` dari x-data induk (preview form).
  - reels=true: roda berputar saat variabel Alpine `playing` bernilai true. reels="always": selalu berputar.
--}}
@props(['color' => 'teal', 'title' => '', 'live' => false, 'reels' => false, 'side' => 'A'])
@php
    $shell = \App\Models\Cassette::colorHex($color);
    $judul = mb_strlen($title) > 28 ? mb_substr($title, 0, 27).'…' : $title;
    $ukuran = mb_strlen($judul) > 20 ? 24 : 29; // judul panjang diperkecil supaya muat di label
    $kelasRoda = $reels === 'always' ? 'reel reel-slow' : 'reel';
    $mono = "font-family=\"'Space Mono', monospace\"";
@endphp
<svg viewBox="0 0 320 200" {{ $attributes->merge(['class' => 'block w-full']) }} role="img" aria-label="Kaset {{ $title }}">
    <rect x="1" y="1" width="318" height="198" rx="12" fill="{{ $shell }}" @if($live) :fill="shell" @endif stroke="#292c27" stroke-width="2.5" />
    <rect x="14" y="13" width="292" height="126" rx="8" fill="#fffcf5" />
    <rect x="14" y="13" width="292" height="10" rx="3" fill="{{ $shell }}" @if($live) :fill="shell" @endif />
    <text x="27" y="38" {!! $mono !!} font-weight="700" font-size="9.5" fill="#292c27">RVC / MIXTAPE</text>
    <text x="289" y="39" {!! $mono !!} font-weight="700" font-size="12" fill="#292c27" text-anchor="end">{{ $side }}</text>
    <text x="27" y="75" font-family="Caveat, cursive" font-weight="700" font-size="{{ $ukuran }}" fill="#292c27" @if($live) x-text="shortTitle" :font-size="shortTitle.length > 20 ? 24 : 29" @endif>{{ $judul }}</text>
    <rect x="56" y="86" width="208" height="41" rx="20.5" fill="#292c27" />
    @foreach ([83, 237] as $x)
        <g class="{{ $kelasRoda }}" @if($reels === true) :class="playing ? 'reel-spin' : ''" @endif>
            <circle cx="{{ $x }}" cy="106.5" r="17" fill="#eae3d2" />
            @foreach ([0, 120, 240] as $sudut)
                <line x1="{{ $x }}" y1="106.5" x2="{{ round($x + 14 * sin(deg2rad($sudut)), 2) }}" y2="{{ round(106.5 - 14 * cos(deg2rad($sudut)), 2) }}" stroke="#bdb39c" stroke-width="2.5" stroke-linecap="round" />
            @endforeach
            <circle cx="{{ $x }}" cy="106.5" r="7" fill="#292c27" />
        </g>
    @endforeach
    <rect x="126" y="96" width="68" height="21" rx="4" fill="#6b6e62" />
    @foreach ([133, 143, 153, 163, 173, 183] as $x)
        <rect x="{{ $x }}" y="100" width="2" height="13" fill="#fffcf5" opacity=".85" />
    @endforeach
    <rect x="77" y="151" width="166" height="36" rx="8" fill="#292c27" />
    <circle cx="96" cy="169" r="4" fill="#eae3d2" />
    <circle cx="224" cy="169" r="4" fill="#eae3d2" />
    <rect x="16" y="156" width="53" height="28" rx="4" fill="#fffcf5" />
    <text x="21" y="175" {!! $mono !!} font-weight="700" font-size="11" fill="#292c27">C–60</text>
    @foreach ([[8, 8], [312, 8], [8, 192], [312, 192]] as [$cx, $cy])
        <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3" fill="#292c27" />
    @endforeach
</svg>
