<x-layouts.base title="Bikin mixtape digital rasa kaset">
    <div x-data="landing" class="overflow-x-hidden">
        <x-site-header />

        <main>
            {{-- ============ HERO ============ --}}
            <section id="hero" class="intro mx-auto max-w-page px-5 pt-12 lg:px-16 lg:pt-[38px]" :class="{ intro }">
                <p class="eyebrow a rise text-center" style="--d:.1s">PERSONAL MIXTAPES. REAL FEELINGS.</p>

                <h1 class="mx-auto mt-6 text-center font-mono text-[38px] font-bold leading-[1.1] tracking-[-.04em] sm:text-6xl lg:text-[72px] lg:leading-[70px]">
                    <span class="a rise block" style="--d:.2s">Bikin mixtape</span>
                    <span class="a rise block" style="--d:.35s">digital rasa kaset.</span>
                </h1>

                {{-- Panggung kaset --}}
                <div class="relative mx-auto mt-14 h-[330px] w-full sm:h-[420px] lg:mt-[60px] lg:h-[450px]">
                    <p class="a fade absolute left-[30px] top-[70px] hidden max-w-[180px] -rotate-2 font-hand text-[32px] font-semibold leading-[46px] text-teal lg:block" style="--d:1.5s">Bukan sekadar playlist.</p>
                    <p class="a fade absolute left-0 top-[330px] hidden font-mono text-[11px] tracking-[.02em] text-muted lg:block" style="--d:1.7s">VOL. 01 &nbsp;/&nbsp; FEEL SOMETHING</p>
                    <p class="a fade absolute right-[150px] top-[10px] hidden font-mono text-[11px] leading-[17px] tracking-[.03em] text-teal lg:block" style="--d:1.6s">SIDE A<br>GOOD MEMORIES</p>
                    <p class="a fade absolute right-[60px] top-[190px] hidden -rotate-2 font-hand text-[32px] font-semibold leading-[46px] text-coral lg:block" style="--d:1.8s">Dari aku,<br>buat kamu.</p>

                    <div class="absolute left-1/2 top-0 h-[80%] w-[min(600px,94%)] -translate-x-1/2" aria-hidden="true">
                        <div class="a blob-in relative h-full w-full">
                            <div class="h-full w-full rounded-[50%] bg-soft"></div>
                            <div class="absolute inset-[7%] rounded-[50%] border border-line"></div>
                        </div>
                    </div>

                    <div class="absolute left-1/2 top-[14%] w-[min(500px,86%)] -translate-x-1/2 sm:top-[12%]">
                        <div class="absolute inset-0 z-[1]" style="transform: rotate(7deg) translate(-44px, -26px)">
                            <div class="a drop-b"><div class="float-b"><x-cassette-svg color="teal" title="Sisi B, pelan-pelan" side="B" reels="always" class="drop-shadow-[0_14px_0_rgba(41,44,39,.10)]" /></div></div>
                        </div>
                        <div class="relative z-[2]" style="transform: rotate(-8deg) translate(34px, 36px)">
                            <div class="a drop-a"><div class="float-a"><x-cassette-svg color="coral" title="Dari aku, buat kamu." reels="always" class="drop-shadow-[0_14px_0_rgba(41,44,39,.10)]" /></div></div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 mx-auto mt-4 text-center">
                    <p class="a rise mx-auto max-w-md text-base leading-[27px] text-muted sm:text-[17px]" style="--d:2s">Pilih lagunya. Tulis ceritanya.<br>Kasih ke orang yang bikin semuanya berarti.</p>
                    <div class="a rise mt-8 flex flex-wrap justify-center gap-3" style="--d:2.15s">
                        @guest
                            <a href="{{ route('register') }}" class="btn px-8">Bikin kaset pertamamu <span class="arr">→</span></a>
                            <a href="{{ route('login') }}" class="btn-secondary px-10">Masuk</a>
                        @else
                            <a href="{{ route('shelf.index') }}" class="btn px-8">Buka rak kasetmu <span class="arr">→</span></a>
                        @endguest
                    </div>
                </div>

                <div class="mt-10 flex items-center justify-between pb-10">
                    <button type="button" @click="ulangi()" class="btn-secondary !px-9">Ulangi opening <span aria-hidden="true">↻</span></button>
                    <span class="hidden font-mono text-[11px] tracking-[.06em] text-muted sm:inline">SCROLL PELAN-PELAN <span class="bob">↓</span></span>
                </div>
            </section>

            {{-- ============ BAND ============ --}}
            <div class="marquee overflow-hidden bg-teal py-[22px] text-paper" aria-label="Bukan sekadar playlist. Ini cara bilang peduli.">
                <div class="marquee-track" aria-hidden="true">
                    @foreach (range(1, 8) as $i)
                        <span class="shrink-0 whitespace-nowrap px-6 font-mono text-sm font-bold tracking-[.12em]">BUKAN SEKADAR PLAYLIST. &nbsp;/&nbsp; INI CARA BILANG PEDULI. <span class="blink mx-6 text-lcd">●</span></span>
                    @endforeach
                </div>
            </div>

            {{-- ============ CARA KERJA ============ --}}
            <section id="cara-kerja" class="mx-auto max-w-page px-5 pb-16 pt-14 lg:px-16 lg:pt-12">
                <div class="grid gap-6 md:grid-cols-[1fr_380px] md:items-start">
                    <h2 class="reveal font-mono text-4xl font-bold leading-[1.25] tracking-[-.03em] sm:text-[40px] sm:leading-[58px]">Sedikit usaha.<br>Banyak rasa.</h2>
                    <p class="reveal text-[15px] leading-[23px] text-muted md:pt-3" style="--d:.15s">Dari lagu favorit sampai pesan kecil di label, semuanya kamu yang tentukan.</p>
                </div>

                <div class="mt-14 grid gap-10 md:grid-cols-3 md:gap-8">
                    @foreach ([
                        ['01', 'Rakit ceritamu', 'Cari lagu favorit dan susun sisi A/B.'],
                        ['02', 'Bikin jadi kamu', 'Pilih warna, tulis label, beri sentuhan personal.'],
                        ['03', 'Tekan play. Ulangi.', 'Putar di dek jadul atau bagikan ke teman.'],
                    ] as $n => [$num, $judul, $teks])
                        <article class="reveal group" style="--d: {{ $n * 0.15 }}s">
                            <div class="draw-line h-px w-full bg-ink" style="--d: {{ $n * 0.15 }}s"></div>
                            <div class="mt-5 flex gap-7 transition-transform duration-300 group-hover:-translate-y-1">
                                <span class="pt-1.5 font-mono text-[11px] font-bold text-coral transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-125">{{ $num }}</span>
                                <div>
                                    <h3 class="text-xl font-semibold tracking-[-.01em]">{{ $judul }}</h3>
                                    <p class="mt-3 text-[15px] leading-6 text-muted">{{ $teks }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- ============ CTA ============ --}}
                <div id="dibuat-untukmu" class="reveal mt-20 rounded-2xl bg-lcd p-8 sm:min-h-[220px]">
                    <div class="flex flex-col justify-between gap-8 sm:flex-row sm:items-center sm:pr-6">
                        <h2 class="max-w-[640px] font-mono text-[26px] font-bold leading-[1.4] tracking-[-.03em] sm:self-start sm:text-[30px] sm:leading-[44px]">Ada lagu yang<br class="hidden sm:inline"> mengingatkanmu pada seseorang?</h2>
                        <a href="{{ auth()->check() ? route('cassettes.create') : route('register') }}" class="btn self-start !px-8 sm:self-center">Mulai bikin mixtape <span class="arr">→</span></a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="mx-auto max-w-page px-5 pb-8 lg:px-16">
            <div class="border-t border-line pt-7 text-xs text-muted">RetroVibeCassette &nbsp;/&nbsp; Made with feeling.</div>
        </footer>
    </div>
</x-layouts.base>
