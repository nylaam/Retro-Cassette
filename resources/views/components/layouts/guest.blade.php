<x-layouts.base :title="$title ?? null">
    <div class="paper-grain flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-xl border-2 border-ink bg-coral text-2xl text-paper shadow-[3px_3px_0_#292c27]">♫</span>
            <span><span class="block font-mono text-xl font-bold leading-none text-ink">RETRO</span><span class="mt-1 block font-mono text-[10px] tracking-[.28em] text-teal">CASSETTE CLUB</span></span>
        </a>
        <div class="w-full max-w-md rounded-[22px] border border-line bg-paper p-7 shadow-[0_8px_0_#e6dece] sm:p-9">
            @if (session('status') && session('status') !== 'verification-link-sent')
                <p class="mb-4 rounded-xl bg-lcd px-4 py-3 text-sm font-semibold text-dark">{{ session('status') }}</p>
            @endif
            {{ $slot }}
        </div>
        <p class="mt-7 font-mono text-[10px] tracking-[.18em] text-muted">A MIXTAPE IS A MESSAGE.</p>
    </div>
</x-layouts.base>
