<x-layouts.base title="Make it a mixtape">
    <div class="paper-grain min-h-screen overflow-hidden text-ink">
        <header class="mx-auto flex max-w-[1240px] items-center justify-between px-5 py-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl border-2 border-ink bg-coral text-xl text-paper shadow-[3px_3px_0_#292c27]">♫</span><span><b class="block font-mono text-lg leading-none">RETRO</b><small class="font-mono text-[9px] tracking-[.25em] text-teal">CASSETTE CLUB</small></span></a>
            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('shelf.index') }}" class="btn-primary !px-5 !py-2.5">My shelf</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-bold hover:bg-soft">Log in</a>
                    <a href="{{ route('register') }}" class="btn-primary !px-5 !py-2.5">Join the club</a>
                @endauth
            </nav>
        </header>
        <main class="mx-auto grid max-w-[1240px] items-center gap-8 px-5 pb-16 pt-8 md:grid-cols-2 lg:px-8 lg:pb-24 lg:pt-14">
            <div class="relative z-10">
                <p class="eyebrow">NOT JUST A PLAYLIST. A LITTLE PIECE OF YOU.</p>
                <h1 class="mt-5 max-w-xl text-5xl font-extrabold leading-[1.02] tracking-[-.065em] sm:text-6xl lg:text-[76px]">Some songs just feel like <span class="font-hand text-coral">someone.</span></h1>
                <p class="mt-6 max-w-md text-base leading-7 text-muted">Make a mixtape with your favorite songs, write a note on the label, and pass that feeling along. Just like the good old days.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn-primary">Make your first mixtape</a>
                        <a href="{{ route('login') }}" class="btn-secondary">I have an account</a>
                    @endguest
                </div>
                <div class="mt-10 flex items-center gap-4 text-xs text-muted"><span class="font-mono text-teal">01</span><span class="h-px w-10 bg-line"></span><span>Pick the songs</span><span>·</span><span>Write the note</span><span>·</span><span>Press play</span></div>
            </div>
            <div class="relative mx-auto w-full max-w-[560px] py-8">
                <div class="absolute inset-8 rotate-[-7deg] rounded-[34px] bg-[#e8d8bb]"></div>
                <div class="relative rotate-[4deg] rounded-[30px] border-2 border-ink bg-[#e9e1d1] p-5 shadow-[10px_12px_0_#292c27] sm:p-8">
                    <div class="flex items-center justify-between font-mono text-[10px] font-bold tracking-[.18em] text-muted"><span>RVC / PERSONAL MIX</span><span>VOL. 001</span></div>
                    <div class="mt-7 rounded-[18px] border-2 border-ink bg-coral p-4 shadow-inner sm:p-6">
                        <div class="rounded-xl bg-paper p-4 sm:p-6">
                            <div class="flex justify-between font-mono text-[10px] font-bold"><span>MADE WITH FEELING</span><span>SIDE A</span></div>
                            <p class="mt-5 font-hand text-4xl font-bold sm:text-5xl">for the long way home</p>
                            <div class="mt-5 flex items-center justify-center gap-5 rounded-xl bg-ink py-5">
                                <span class="tape-spin grid h-16 w-16 place-items-center rounded-full border-[7px] border-[#d7cdb9] bg-[#a89d88]"><span class="h-4 w-4 rounded-full bg-ink"></span></span>
                                <span class="h-8 w-14 rounded bg-[#77796d]"></span>
                                <span class="tape-spin grid h-16 w-16 place-items-center rounded-full border-[7px] border-[#d7cdb9] bg-[#a89d88]"><span class="h-4 w-4 rounded-full bg-ink"></span></span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between font-mono text-[10px] font-bold text-paper"><span>TYPE II / 60 MIN</span><span>♥ PLAY IT LOUD</span></div>
                    </div>
                    <div class="mt-6 flex items-center justify-between"><span class="font-hand text-2xl font-bold">a memory, on repeat.</span><span class="grid h-11 w-11 place-items-center rounded-full border-2 border-ink bg-gold text-xl">♫</span></div>
                </div>
                <span class="absolute -right-1 top-2 rotate-12 rounded-full border border-ink bg-lcd px-4 py-2 font-mono text-[10px] font-bold text-dark shadow-[2px_2px_0_#292c27] sm:-right-5">PRESS PLAY ▶</span>
                <span class="absolute -bottom-1 -left-2 -rotate-12 rounded-full border border-ink bg-purple px-4 py-2 font-hand text-xl font-bold text-paper shadow-[2px_2px_0_#292c27]">made for you!</span>
            </div>
        </main>
        <footer class="mx-auto flex max-w-[1240px] justify-between border-t border-line px-5 py-6 font-mono text-[9px] tracking-[.16em] text-muted lg:px-8"><span>RETRO CASSETTE CLUB</span><span>GOOD MUSIC. GOOD MEMORIES.</span></footer>
    </div>
</x-layouts.base>
