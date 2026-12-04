<x-layouts.base :title="$title ?? null">
    <div class="paper-grain min-h-screen text-ink">
        <nav class="sticky top-0 z-30 border-b border-line/80 bg-cream/95 backdrop-blur-md">
            <div class="mx-auto flex min-h-[76px] max-w-[1240px] items-center justify-between gap-4 px-4 lg:px-8">
                <a href="{{ route('shelf.index') }}" class="group flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl border-2 border-ink bg-coral text-xl text-paper shadow-[3px_3px_0_#292c27]">♫</span>
                    <span><span class="block font-mono text-lg font-bold leading-none tracking-tight">RETRO</span><span class="mt-1 block font-mono text-[10px] font-bold tracking-[.28em] text-teal">CASSETTE CLUB</span></span>
                </a>

                <div class="hidden items-center gap-2 sm:flex">
                    <a
                        href="{{ route('shelf.index') }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold {{ request()->routeIs('shelf.index') ? 'bg-soft text-teal' : 'text-muted hover:bg-soft' }}">
                        My shelf
                    </a>

                    @php
                    $permintaan = auth()->user()
                    ->receivedRequests()
                    ->pending()
                    ->count();
                    @endphp

                    <a
                        href="{{ route('friends.index') }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold {{ request()->routeIs('friends.*') ? 'bg-soft text-teal' : 'text-muted hover:bg-soft' }}">
                        Friends

                        @if ($permintaan > 0)
                        <span class="ml-1 rounded-full bg-coral px-2 py-0.5 text-[10px] font-bold text-paper">
                            {{ $permintaan }}
                        </span>
                        @endif
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="hidden text-sm font-semibold hover:text-teal sm:block">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-full border border-line bg-paper px-4 py-2 text-xs font-bold hover:border-coral hover:text-coral">Keluar</button>
                    </form>
                </div>
            </div>
        </nav>

        <main>
            {{ $slot }}
        </main>

        <footer class="mx-auto mt-12 flex max-w-[1240px] flex-col justify-between gap-2 border-t border-line px-4 py-7 text-xs text-muted sm:flex-row lg:px-8"><span class="font-mono tracking-wider">MADE FOR THE LOVE OF MIXTAPES</span><span>Put a little feeling on repeat. ♡</span></footer>
    </div>
</x-layouts.base>