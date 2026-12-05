{{-- Logo teks. Publik/landing: "Retro", di dalam aplikasi: "RetroVibe" (sesuai desain). --}}
@props(['name' => 'Retro', 'href' => null])
<a href="{{ $href ?? url('/') }}" {{ $attributes->merge(['class' => 'block leading-none']) }} aria-label="{{ $name }} Cassette">
    <b class="block font-mono text-[22px] font-bold tracking-tight">{{ $name }}</b>
    <small class="mt-1 block font-mono text-[9px] font-bold tracking-[.28em] text-teal">CASSETTE</small>
</a>
