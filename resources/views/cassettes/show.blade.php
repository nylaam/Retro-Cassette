@php
    $lagu = $cassette->tracks->map(fn ($t) => [
        'id' => $t->id, 'title' => $t->title, 'artist' => $t->artist, 'side' => $t->side,
        'duration' => (int) $t->duration_sec, 'source_id' => $t->source_id,
    ])->values();
    $meta = ['id' => $cassette->id, 'title' => $cassette->title, 'color' => $cassette->color, 'url' => route('cassettes.show', $cassette)];
    $milikSendiri = $cassette->user_id === auth()->id();
    $totalDetik = $cassette->tracks->sum('duration_sec');
    $kembali = match (true) {
        $milikSendiri => [route('shelf.index'), 'Kembali ke rak'],
        auth()->user()->isFriendWith($cassette->user) => [route('friends.shelf', $cassette->user_id), 'Kembali ke rak '.strtok($cassette->user->name, ' ')],
        default => [route('shelf.index'), 'Kembali ke rak'],
    };
@endphp
<x-layouts.app :title="$cassette->title">
    <div x-data="cassettePage(@js($meta), @js($lagu), @js(route('lyrics.show')))">
        <a href="{{ $kembali[0] }}" class="link !text-xs">← {{ $kembali[1] }}</a>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_1fr] lg:gap-16">
            {{-- Kiri: kaset besar --}}
            <section class="panel-sand self-start !p-8 sm:!p-10">
                <p class="eyebrow" x-text="sedangPutar ? 'SEDANG DIPUTAR / SISI ' + (lagu?.side ?? 'A') : 'LIVE PREVIEW / SISI A'">LIVE PREVIEW / SISI A</p>
                <div class="mx-auto mt-6 max-w-[480px]" :class="sedangPutar ? '-rotate-1' : ''" style="transition: transform .6s cubic-bezier(.2,.8,.2,1)">
                    <x-cassette-svg :color="$cassette->color" :title="$cassette->title" class="drop-shadow-[0_10px_0_rgba(41,44,39,.1)]" />
                </div>
                @if ($cassette->note)
                    <p class="mt-6 font-hand text-[30px] font-semibold leading-9">{{ $cassette->note }}</p>
                @endif
            </section>

            {{-- Kanan: info + daftar lagu --}}
            <div>
                <h1 class="font-mono text-[32px] font-bold leading-[1.2] tracking-[-.03em] sm:text-4xl">{{ $cassette->title }}</h1>
                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-muted">
                    <x-badge :visibility="$cassette->visibility" />
                    <span>{{ $cassette->tracks->count() }} lagu · {{ \App\Support\Duration::format($totalDetik) }} · {{ \App\Models\Cassette::COLORS[$cassette->color]['name'] ?? '' }}</span>
                    @unless ($milikSendiri)<span>oleh {{ $cassette->user->name }}</span>@endunless
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($cassette->tracks->isNotEmpty())
                        <button type="button" class="btn min-w-[200px]" @click="utama()">
                            <span class="eq" x-show="sedangPutar" aria-hidden="true"><span></span><span></span><span></span></span>
                            <span x-text="sedangPutar ? 'Jeda' : (aktif ? '▶ Lanjut putar' : '▶ Putar kaset')">▶ Putar kaset</span>
                        </button>
                    @endif
                    @can('update', $cassette)
                        <a href="{{ route('cassettes.edit', $cassette) }}" class="btn-secondary">Edit kaset</a>
                    @endcan
                </div>

                @if ($cassette->tracks->isEmpty())
                    <div class="mt-10 rounded-xl bg-soft px-6 py-10 text-center">
                        <p class="font-hand text-3xl font-bold">Di sini masih sunyi.</p>
                        <p class="mt-1 text-sm text-muted">Kaset ini belum punya lagu.</p>
                    </div>
                @else
                    @foreach (['A', 'B'] as $sisi)
                        @php($daftar = $lagu->where('side', $sisi))
                        @continue($daftar->isEmpty())
                        <section class="mt-9">
                            <p class="eyebrow">SISI {{ $sisi }} / {{ \App\Support\Duration::format($daftar->sum('duration')) }}</p>
                            <ol class="mt-3 divide-y divide-line border-y border-line">
                                @foreach ($daftar as $gi => $track)
                                    <li>
                                        <button type="button" @click="putar({{ $gi }})"
                                                class="group flex w-full items-center gap-4 py-3 text-left hover:text-teal" :class="barisAktif({{ $track['id'] }}) ? 'text-teal' : ''">
                                            <span class="w-6 font-mono text-xs text-muted">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="min-w-0 flex-1 truncate"><span class="font-medium">{{ $track['title'] }}</span> <span class="text-muted">— {{ $track['artist'] }}</span></span>
                                            <span class="eq text-teal" x-show="barisAktif({{ $track['id'] }}) && player.playing" aria-hidden="true"><span></span><span></span><span></span></span>
                                            <span class="font-mono text-xs text-muted">{{ \App\Support\Duration::format($track['duration']) }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endforeach
                @endif

                {{-- Lirik lagu yang sedang diputar --}}
                <section class="mt-9 rounded-xl bg-dark p-5 text-paper" aria-live="polite">
                    <div class="flex items-center justify-between"><h2 class="font-mono text-xs font-bold tracking-wider text-lcd">LIRIK</h2><span class="font-mono text-[10px] text-lcd/70" x-text="lagu ? lagu.artist : ''"></span></div>
                    <p x-show="lyricsState === 'idle'" class="mt-3 text-sm text-paper/70">Putar sebuah lagu untuk menampilkan liriknya.</p>
                    <p x-show="lyricsState === 'loading'" x-cloak class="mt-3 text-sm text-paper/70">Mencari lirik…</p>
                    <div x-show="lyricsState === 'missing'" x-cloak><p class="mt-3 font-mono text-sm font-bold">Lirik belum tersedia</p><p class="mt-1 text-xs text-paper/70">Musiknya tetap bisa kamu nikmati.</p></div>
                    <pre x-show="lyricsState === 'ready'" x-cloak x-text="lyrics" class="mt-3 max-h-64 overflow-y-auto whitespace-pre-wrap font-sans text-sm leading-6 text-paper/90"></pre>
                </section>
                <p class="mt-3 text-[11px] leading-4 text-muted">Pemutaran lewat YouTube. Ketersediaan video bergantung pada sumbernya.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
