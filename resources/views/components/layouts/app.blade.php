<x-layouts.base :title="$title ?? null">
    <div class="flex min-h-screen flex-col">
        <div id="page" class="flex-1">
            <header class="border-b border-ink">
                <div class="mx-auto flex max-w-page flex-wrap items-center justify-between gap-x-6 gap-y-2 px-5 pt-4 lg:px-16 lg:pt-0">
                    <x-brand name="RetroVibe" :href="route('shelf.index')" class="lg:py-6" />

                    @php
                        $permintaan = auth()->user()->receivedRequests()->pending()->count();
                        $nav = [
                            ['Rak saya', route('shelf.index'), request()->routeIs('shelf.*', 'cassettes.*')],
                            ['Teman', route('friends.index'), request()->routeIs('friends.*')],
                        ];
                    @endphp
                    <nav class="order-3 flex w-full items-stretch gap-8 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:order-none lg:w-auto lg:gap-10 lg:overflow-visible" aria-label="Utama">
                        @foreach ($nav as [$nama, $url, $aktif])
                            <a href="{{ $url }}" @if($aktif) aria-current="page" @endif
                               class="relative flex items-center py-3 text-sm lg:py-[38px] {{ $aktif ? 'font-semibold text-teal' : 'hover:text-teal' }}">
                                {{ $nama }}
                                @if ($nama === 'Teman' && $permintaan > 0)
                                    <span class="ml-1.5 rounded-full bg-coral px-1.5 py-0.5 font-mono text-[10px] font-bold leading-none text-paper">{{ $permintaan }}</span>
                                @endif
                                @if ($aktif)<span class="absolute inset-x-0 bottom-[-1px] h-1 bg-teal"></span>@endif
                            </a>
                        @endforeach
                        <a href="#tape-player" data-no-nav class="flex items-center py-3 text-sm hover:text-teal lg:py-[38px]">Tape player</a>
                    </nav>

                    <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif
                       class="text-sm hover:text-teal {{ request()->routeIs('profile.*') ? 'font-semibold text-teal' : '' }}">{{ auth()->user()->name }} / Akun</a>
                </div>
            </header>

            <main class="mx-auto w-full max-w-page px-5 pb-16 pt-9 lg:px-16 lg:pt-10">
                {{ $slot }}
            </main>
        </div>

        <x-player-bar />
    </div>
</x-layouts.base>