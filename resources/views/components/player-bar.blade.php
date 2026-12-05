{{-- Tape player (bar bawah). Berada di luar #page sehingga musik tidak putus saat pindah halaman.
     Status disimpan di Alpine store `player` (resources/js/tape-player.js). Embed YouTube tetap terlihat sesuai ketentuan YouTube. --}}
<section id="tape-player" class="border-t border-ink bg-soft" x-data aria-label="Tape player">
    <div class="mx-auto grid max-w-page gap-5 px-5 py-5 lg:grid-cols-[300px_1fr] lg:gap-8 lg:px-16">
        {{-- Kartu YouTube --}}
        <div class="w-full max-w-[300px] overflow-hidden rounded-lg bg-dark lg:h-[200px]">
            <p class="truncate bg-ink px-3 py-2.5 text-xs text-paper" x-text="$store.player.current ? $store.player.current.artist + ' · ' + $store.player.current.title : 'Tape player'">Tape player</p>
            <template x-if="$store.player.videoUrl">
                <iframe :key="$store.player.videoUrl" :src="$store.player.videoUrl" x-init="$store.player.frame = $el" @load="$store.player.sync()"
                        class="block aspect-video h-[164px] w-full" title="Pemutar YouTube" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </template>
            <div x-show="!$store.player.videoUrl" class="flex h-[164px] flex-col justify-between p-4">
                <p class="font-mono text-[22px] font-bold leading-9 text-lcd">TAPE<br>PLAYER</p>
                <p class="text-xs font-semibold text-paper">YouTube</p>
            </div>
        </div>

        {{-- Info + kontrol --}}
        <div class="min-w-0 self-center">
            <div class="flex flex-col justify-between gap-5 xl:flex-row xl:items-start">
                <div class="min-w-0">
                    <p class="eyebrow" x-text="($store.player.playing ? 'SEDANG DIPUTAR' : 'SIAP DIPUTAR') + ' / SISI ' + ($store.player.current?.side ?? 'A')">SIAP DIPUTAR / SISI A</p>
                    <p class="mt-3 truncate text-2xl font-medium" x-text="$store.player.current ? $store.player.current.title : 'Belum ada kaset diputar'">Belum ada kaset diputar</p>
                    <p class="mt-2 truncate text-sm text-muted">
                        <template x-if="$store.player.current">
                            <span><span x-text="$store.player.current.artist"></span> · <a :href="$store.player.cassette.url" class="hover:text-teal hover:underline" x-text="$store.player.cassette.title"></a></span>
                        </template>
                        <span x-show="!$store.player.current">Buka sebuah kaset dari rak, lalu tekan putar.</span>
                    </p>
                    <p x-show="$store.player.error" x-cloak class="mt-2 text-sm font-medium text-error" role="alert">
                        <span x-text="$store.player.pesanError"></span>
                        <a :href="$store.player.youtubeUrl" target="_blank" rel="noopener" class="ml-1 underline">Tonton di YouTube ↗</a>
                    </p>
                </div>
                <div class="flex shrink-0 gap-3">
                    <button type="button" class="btn-secondary !px-6" @click="$store.player.prev()" :disabled="!$store.player.current">Sebelumnya</button>
                    <button type="button" class="btn min-w-[140px]" @click="$store.player.toggle()" :disabled="!$store.player.current" :aria-pressed="$store.player.playing">
                        <span class="eq" x-show="$store.player.playing" aria-hidden="true"><span></span><span></span><span></span></span>
                        <span x-text="$store.player.playing ? 'Jeda' : '▶ Putar'">▶ Putar</span>
                    </button>
                    <button type="button" class="btn-secondary !px-6" @click="$store.player.next()" :disabled="!$store.player.current">Berikutnya</button>
                </div>
            </div>

            {{-- Progress (bisa diklik untuk loncat) --}}
            <div class="mt-6">
                <div class="group relative h-4 cursor-pointer" @click="$store.player.seekFromEvent($event)" role="progressbar" aria-label="Posisi lagu"
                     :aria-valuenow="Math.round($store.player.progress * 100)" aria-valuemin="0" aria-valuemax="100">
                    <div class="absolute inset-x-0 top-1/2 h-1 -translate-y-1/2 rounded bg-line"></div>
                    <div class="absolute left-0 top-1/2 h-1 -translate-y-1/2 rounded bg-teal transition-[width] duration-300" :style="{ width: ($store.player.progress * 100) + '%' }"></div>
                </div>
                <div class="mt-1 flex justify-between font-mono text-[11px] text-muted">
                    <span x-text="$store.player.fmt($store.player.time)">00:00</span>
                    <span x-text="$store.player.fmt($store.player.length)">00:00</span>
                </div>
            </div>
        </div>
    </div>
</section>
