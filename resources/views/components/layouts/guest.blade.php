{{-- Layout masuk/daftar & halaman akun lain: panel sand berisi kaset miring (kiri) + form (kanan).
     Props: eyebrow, heading, sub, color, label (tulisan di kaset), footnote. Isi form lewat $slot. --}}
@props(['title' => null, 'eyebrow' => null, 'heading' => '', 'sub' => null, 'color' => 'purple', 'label' => 'A new side of you', 'footnote' => null])
<x-layouts.base :title="$title">
    <x-site-header />
    <div class="mx-auto grid max-w-page gap-8 px-5 py-8 lg:grid-cols-[650px_1fr] lg:gap-[136px] lg:px-16 lg:py-10">
        {{-- Panel kiri --}}
        <aside class="relative hidden min-h-[744px] overflow-hidden rounded-2xl bg-soft p-10 lg:block" aria-hidden="true">
            <p class="font-mono text-[40px] font-bold uppercase leading-[61px] tracking-[-.02em]">Your music,<br>your little<br>time machine.</p>
            <div class="absolute bottom-24 left-8 w-[480px] -rotate-[4deg] transition duration-500 hover:rotate-0">
                <x-cassette-svg :color="$color" :title="$label" reels="always" class="drop-shadow-[0_10px_0_rgba(41,44,39,.1)]" />
            </div>
            <p class="absolute bottom-7 left-10 font-mono text-[11px] font-bold uppercase tracking-[.04em] text-teal">Record something worth keeping.</p>
        </aside>

        {{-- Kanan: form --}}
        <section class="mx-auto w-full max-w-[462px] self-center py-6 lg:mx-0">
            @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
            <h1 class="mt-5 font-mono text-[32px] font-bold leading-[52px] tracking-[-.03em] sm:text-[36px]">{!! $heading !!}</h1>
            @if ($sub)<p class="mt-3 text-base leading-6 text-muted">{{ $sub }}</p>@endif

            @if (session('status') && ! in_array(session('status'), ['verification-link-sent', 'password-updated', 'profile-updated'], true))
                <p class="banner mt-6 font-medium" role="status">{{ session('status') }}</p>
            @endif

            <div class="mt-8">{{ $slot }}</div>

            @if ($footnote)<p class="mt-8 text-xs leading-[17px] text-muted">{{ $footnote }}</p>@endif
        </section>
    </div>
</x-layouts.base>
