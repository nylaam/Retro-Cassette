@php
    $lagu = $cassette->tracks->map(fn ($t) => [
        'id' => $t->id, 'title' => $t->title, 'artist' => $t->artist, 'side' => $t->side,
        'duration' => (int) $t->duration_sec, 'source_type' => $t->source_type, 'source_id' => $t->source_id,
    ])->values();
@endphp
<x-layouts.app :title="$cassette->title">
    <section class="mx-auto max-w-[1120px] px-4 pb-14 pt-9 lg:px-8 lg:pt-12" x-data="tapePlayer(@js($lagu), @js(route('lyrics.show')))">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ url()->previous() !== url()->current() && str_starts_with(url()->previous(), url('/friends')) ? url()->previous() : route('shelf.index') }}" class="text-xs font-bold text-muted hover:text-teal">← BACK</a>
            @can('update', $cassette)
                <a href="{{ route('cassettes.edit', $cassette) }}" class="btn-secondary !py-2 !text-xs">Edit cassette ✎</a>
            @endcan
        </div>

        <div class="mt-7 grid gap-7 lg:grid-cols-[1.1fr_.9fr]">
            <section class="rounded-[24px] border border-[#c9c0ad] bg-[#e9e1d1] p-4 shadow-[0_7px_0_#d5cdbb] sm:p-7">
                <div class="flex items-center justify-between px-1"><span class="font-mono text-[10px] font-bold tracking-[.18em] text-muted">RETRO CASSETTE · STEREO</span><span class="h-2 w-2 rounded-full bg-coral shadow-[0_0_0_4px_#ce543d20]"></span></div>
                <div class="mt-5 rounded-[18px] border-2 border-[#292c27] bg-[#353a34] p-4 shadow-inner sm:p-6">
                    <div class="mb-4 flex items-center justify-between font-mono text-[9px] tracking-widest text-[#d6e1b2]">PLAYBACK DECK <span>REC / PLAY</span></div>
                    <div class="mx-auto max-w-[520px]"><x-cassette-svg :color="$cassette->color" :title="$cassette->title" :reels="true" /></div>
                    <div class="mt-4 flex items-center justify-between rounded-lg bg-[#d6e1b2] px-4 py-3 font-mono text-xs text-[#243c32]">
                        <span class="truncate" x-text="current ? current.title : 'NO TAPE LOADED'">NO TAPE LOADED</span>
                        <span class="ml-3 shrink-0" x-text="playing ? '▶ PLAY' : '■ STOP'">■ STOP</span>
                    </div>
                </div>
                <div class="mt-5 flex items-center justify-center gap-3">
                    <button type="button" @click="select(index - 1)" :disabled="!tracks.length" aria-label="Previous track" class="grid h-12 w-12 place-items-center rounded-full border border-ink bg-paper text-lg shadow-[0_3px_0_#c9c0ad] hover:-translate-y-0.5 disabled:opacity-40">|◀</button>
                    <button type="button" @click="toggle()" :disabled="!current" :aria-label="playing ? 'Pause' : 'Play'" class="grid h-16 w-16 place-items-center rounded-full border-2 border-ink bg-coral text-2xl text-paper shadow-[0_4px_0_#292c27] hover:-translate-y-0.5 disabled:opacity-40" x-text="playing ? 'Ⅱ' : '▶'">▶</button>
                    <button type="button" @click="select(index + 1)" :disabled="!tracks.length" aria-label="Next track" class="grid h-12 w-12 place-items-center rounded-full border border-ink bg-paper text-lg shadow-[0_3px_0_#c9c0ad] hover:-translate-y-0.5 disabled:opacity-40">▶|</button>
                </div>
                <p class="mt-4 text-center font-mono text-[9px] tracking-widest text-muted">SIDE A → SIDE B · KEEP THE MUSIC CLOSE</p>
            </section>

            <div class="space-y-5">
                <div>
                    <p class="eyebrow">NOW PLAYING / YOUR MIXTAPE</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-[-.04em] sm:text-4xl">{{ $cassette->title }}<span class="text-coral">.</span></h1>
                    @if ($cassette->user_id !== auth()->id())<p class="mt-1 text-xs text-muted">Dibuat oleh {{ $cassette->user->name }}</p>@endif
                    @if ($cassette->note)
                        <p class="mt-2 font-hand text-2xl font-semibold text-muted">“{{ $cassette->note }}”</p>
                    @else
                        <p class="mt-2 text-sm text-muted">A collection made to be played again.</p>
                    @endif
                </div>

                <div class="panel p-5">
                    <div class="flex items-center justify-between"><h2 class="font-mono text-sm font-bold">TRACKLIST</h2><span class="font-mono text-[10px] text-muted">{{ $cassette->tracks->count() }} TRACKS</span></div>
                    @if ($cassette->tracks->isEmpty())
                        <div class="py-9 text-center"><p class="font-hand text-2xl font-bold">It's quiet in here.</p><p class="mt-1 text-xs text-muted">This cassette doesn't have any tracks yet.</p></div>
                    @else
                        <ol class="mt-3 divide-y divide-line">
                            @foreach ($lagu as $i => $track)
                                <li class="flex items-center gap-3 py-3">
                                    <span class="w-7 font-mono text-[10px] text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <button type="button" @click="select({{ $i }})" class="min-w-0 flex-1 text-left">
                                        <span class="block truncate text-sm font-bold" :class="index === {{ $i }} ? 'text-teal' : ''">{{ $track['title'] }}</span>
                                        <span class="mt-0.5 block truncate text-xs text-muted">{{ $track['artist'] }} · Side {{ $track['side'] }}</span>
                                    </button>
                                    <span class="font-mono text-[10px] text-muted">{{ floor($track['duration'] / 60) }}:{{ str_pad($track['duration'] % 60, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span x-show="index === {{ $i }}" x-cloak class="text-teal">♫</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="rounded-[18px] bg-dark p-5 text-paper">
                    <div class="flex items-center justify-between"><h2 class="font-mono text-xs font-bold tracking-wider text-lcd">LYRICS</h2><span class="font-mono text-[9px] text-lcd/70" x-text="current ? current.artist : ''"></span></div>
                    <p x-show="lyricsState === 'idle'" class="mt-3 text-sm text-paper/70">Pilih lagu untuk menampilkan liriknya.</p>
                    <p x-show="lyricsState === 'loading'" x-cloak class="mt-3 text-sm text-paper/70">Mencari lirik…</p>
                    <p x-show="lyricsState === 'missing'" x-cloak class="mt-3 font-mono text-sm font-bold">Lirik belum tersedia</p>
                    <p x-show="lyricsState === 'missing'" x-cloak class="mt-1 text-xs text-paper/70">Musiknya tetap bisa kamu nikmati.</p>
                    <pre x-show="lyricsState === 'ready'" x-cloak x-text="lyrics" class="mt-3 max-h-64 overflow-y-auto whitespace-pre-wrap font-sans text-sm leading-6 text-paper/90"></pre>
                </div>

                <div class="panel p-5">
                    <div class="flex items-center justify-between"><h2 class="font-mono text-xs font-bold">YOUTUBE PLAYER</h2><span class="rounded-full bg-lcd px-2 py-1 font-mono text-[9px] text-dark">EMBED</span></div>
                    <div x-show="videoUrl" x-cloak class="mt-3 aspect-video overflow-hidden rounded-xl bg-ink">
                        <template x-if="videoUrl">
                            <iframe x-ref="frame" :src="videoUrl" @load="sync()" class="h-full w-full" title="YouTube audio player" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </template>
                    </div>
                    <p x-show="!videoUrl" class="mt-3 rounded-xl bg-soft p-4 text-xs leading-5 text-muted">Choose a track from the list to load its YouTube player. The player remains visible to comply with YouTube embed requirements.</p>
                    <p class="mt-2 text-[10px] leading-4 text-muted">Playback is provided by YouTube. Availability and playback controls may depend on the source video.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
