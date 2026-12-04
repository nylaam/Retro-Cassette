@php
    $editing = $cassette->exists;
    $awal = [
        'title' => old('title', $cassette->title ?? ''),
        'color' => old('color', $cassette->color ?: 'coral'),
        'note' => old('note', $cassette->note ?? ''),
        'tracks' => old('tracks', $editing
            ? $cassette->tracks->map(fn ($t) => [
                'title' => $t->title, 'artist' => $t->artist, 'duration_sec' => $t->duration_sec,
                'source_type' => $t->source_type, 'source_id' => $t->source_id, 'side' => $t->side,
            ])->all()
            : []),
    ];
    $warna = [
        ['key' => 'coral', 'name' => 'Burnt coral', 'hex' => '#ce543d'],
        ['key' => 'teal', 'name' => 'Deep teal', 'hex' => '#28645d'],
        ['key' => 'purple', 'name' => 'Dusty violet', 'hex' => '#82719b'],
        ['key' => 'mustard', 'name' => 'Golden hour', 'hex' => '#d4a440'],
    ];
    $pesanLagu = collect($errors->getMessages())->filter(fn ($v, $k) => str_starts_with($k, 'tracks'))->flatten()->unique();
@endphp
<x-layouts.app :title="$editing ? 'Edit cassette' : 'Make a cassette'">
    <section class="mx-auto max-w-[1080px] px-4 pb-14 pt-9 lg:px-8 lg:pt-12" x-data="cassetteForm(@js($awal), @js($warna), @js(route('songs.search')))">
        <a href="{{ route('shelf.index') }}" class="text-xs font-bold text-muted hover:text-teal">← BACK TO SHELF</a>

        <div class="mt-5 grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-start">
            <div class="lg:sticky lg:top-28">
                <p class="eyebrow">{{ $editing ? 'REWORK YOUR MIXTAPE' : 'A NEW MIXTAPE BEGINS' }}</p>
                <h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em]">{{ $editing ? 'Make it yours.' : 'Build your tape.' }}</h1>
                <p class="mt-3 max-w-sm text-sm leading-6 text-muted">Give this collection a name, a color, and a little note. The best mixtapes always have a story.</p>
                <div class="panel mt-8 p-5">
                    <div class="flex items-center justify-between"><span class="eyebrow">LIVE PREVIEW</span><span class="font-mono text-[10px] text-muted">C—60 / SIDE A</span></div>
                    <div class="mt-4"><x-cassette-svg :live="true" /></div>
                    <p class="mt-3 min-h-6 font-hand text-2xl font-bold text-ink" x-text="note || 'A little note goes here…'"></p>
                </div>
            </div>

            <form method="POST" action="{{ $editing ? route('cassettes.update', $cassette) : route('cassettes.store') }}" class="space-y-6">
                @csrf
                @if ($editing) @method('PUT') @endif

                <section class="panel p-6 sm:p-7">
                    <div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-teal font-mono text-xs font-bold text-paper">01</span><div><p class="eyebrow">THE LABEL</p><h2 class="font-mono text-lg font-bold">Tape details</h2></div></div>

                    <label class="mt-6 block text-sm font-bold">Cassette title <span class="text-coral">*</span>
                        <input name="title" x-model="title" maxlength="40" required placeholder="e.g. songs for the long way home" class="field mt-2">
                        <span class="mt-1 block text-right text-[10px] text-muted"><span x-text="title.length">0</span>/40</span>
                        @error('title')<span class="text-xs text-error">{{ $message }}</span>@enderror
                    </label>

                    <div class="mt-5">
                        <p class="text-sm font-bold">Choose a shell color</p>
                        <input type="hidden" name="color" :value="color">
                        <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <template x-for="c in colors" :key="c.key">
                                <button type="button" @click="color = c.key" class="rounded-xl border p-3 text-left" :class="color === c.key ? 'border-ink bg-soft ring-1 ring-ink' : 'border-line hover:bg-soft/60'">
                                    <span class="mb-2 block h-8 rounded-lg" :style="{ backgroundColor: c.hex }"></span>
                                    <span class="text-[11px] font-bold" x-text="c.name"></span>
                                </button>
                            </template>
                        </div>
                        @error('color')<span class="text-xs text-error">{{ $message }}</span>@enderror
                    </div>

                    <label class="mt-5 block text-sm font-bold">Handwritten note <span class="font-normal text-muted">· optional</span>
                        <textarea name="note" x-model="note" maxlength="200" rows="2" placeholder="For the days that feel like summer…" class="field mt-2 resize-none"></textarea>
                        @error('note')<span class="text-xs text-error">{{ $message }}</span>@enderror
                    </label>

                    <label class="mt-5 block text-sm font-bold">Who can see this tape?
                        <select name="visibility" class="field mt-2">
                            @foreach (['private' => 'Private — just me', 'friends' => 'Friends', 'public' => 'Public — anyone logged in'] as $nilai => $teks)
                                <option value="{{ $nilai }}" @selected(old('visibility', $cassette->visibility ?: 'private') === $nilai)>{{ $teks }}</option>
                            @endforeach
                        </select>
                        @error('visibility')<span class="text-xs text-error">{{ $message }}</span>@enderror
                    </label>
                </section>

                <section class="panel p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-coral font-mono text-xs font-bold text-paper">02</span><div><p class="eyebrow">THE TRACKLIST</p><h2 class="font-mono text-lg font-bold">Add your songs</h2></div></div>
                        <span class="font-mono text-xs text-muted"><span x-text="tracks.length">0</span>/30</span>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-muted">Cari lagu di YouTube, atau tempel URL / ID video. Audio diputar lewat YouTube; tidak ada file MP3 yang diunggah.</p>

                    {{-- Pencarian lagu --}}
                    <div class="mt-5">
                        <div class="flex gap-2">
                            <input type="search" x-model="query" @keydown.enter.prevent="cari()" placeholder="Judul lagu, nama artis, atau URL YouTube" class="field" aria-label="Cari lagu">
                            <button type="button" @click="cari()" :disabled="searching || query.trim().length < 2" class="btn-primary shrink-0 disabled:opacity-50" x-text="searching ? 'Mencari…' : 'Cari'">Cari</button>
                        </div>
                        <p x-show="searchMessage" x-cloak class="mt-2 text-xs text-error" x-text="searchMessage"></p>
                        <ul x-show="results.length" x-cloak class="mt-3 divide-y divide-line overflow-hidden rounded-xl border border-line bg-[#faf6ec]">
                            <template x-for="r in results" :key="r.source_id">
                                <li class="flex flex-wrap items-center gap-3 p-3">
                                    <img x-show="r.thumbnail" :src="r.thumbnail" alt="" class="h-10 w-14 shrink-0 rounded object-cover" loading="lazy">
                                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-bold" x-text="r.title"></p><p class="truncate text-xs text-muted"><span x-text="r.artist"></span> · <span x-text="durasi(r.duration_sec)"></span></p></div>
                                    <div class="flex shrink-0 gap-1.5 text-[11px] font-bold">
                                        <button type="button" @click="tambah(r, 'A')" class="rounded-full border border-line bg-paper px-3 py-1.5 hover:border-teal hover:text-teal">＋ Side A</button>
                                        <button type="button" @click="tambah(r, 'B')" class="rounded-full border border-line bg-paper px-3 py-1.5 hover:border-teal hover:text-teal">＋ Side B</button>
                                        <button type="button" @click="keWaitlist(r)" class="rounded-full border border-line bg-paper px-3 py-1.5 hover:border-coral hover:text-coral">Waiting list</button>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <p x-show="notice" x-cloak x-transition class="mt-3 rounded-lg bg-lcd px-3 py-2 text-xs font-semibold text-dark" role="status" x-text="notice"></p>

                    {{-- Waiting list --}}
                    <div x-show="waitlist.length" x-cloak class="mt-5 rounded-xl border border-dashed border-line bg-cream/60 p-4">
                        <div class="flex items-center justify-between"><span class="font-mono text-[10px] font-bold tracking-wider text-coral">WAITING LIST · <span x-text="waitlist.length"></span></span><button type="button" @click="kosongkanWaitlist()" class="text-[11px] font-bold text-muted hover:text-error">Kosongkan</button></div>
                        <ul class="mt-2 divide-y divide-line">
                            <template x-for="(w, i) in waitlist" :key="w.source_id">
                                <li class="flex flex-wrap items-center gap-2 py-2">
                                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-bold" x-text="w.title"></p><p class="truncate text-xs text-muted" x-text="w.artist"></p></div>
                                    <div class="flex shrink-0 gap-1.5 text-[11px] font-bold">
                                        <button type="button" @click="dariWaitlist(i, 'A')" class="rounded-full bg-teal px-3 py-1.5 text-paper">→ A</button>
                                        <button type="button" @click="dariWaitlist(i, 'B')" class="rounded-full bg-teal px-3 py-1.5 text-paper">→ B</button>
                                        <button type="button" @click="hapusWaitlist(i)" class="px-2 py-1.5 text-error" aria-label="Hapus dari waiting list">✕</button>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>

                    {{-- Lagu di kaset: urut sisi A lalu B --}}
                    <div x-show="!tracks.length" class="mt-5 rounded-xl border border-dashed border-line bg-cream/60 px-4 py-8 text-center"><p class="font-hand text-2xl font-bold">Your tracklist is waiting.</p><p class="mt-1 text-xs text-muted">Cari lagu di atas, atau tambahkan secara manual.</p></div>

                    <template x-for="(track, i) in tracks" :key="track.uid">
                        <div>
                            <div x-show="awalSisi(i)" class="mt-6 flex items-center justify-between border-b border-line pb-1">
                                <span class="font-mono text-[11px] font-bold tracking-[.18em] text-ink" x-text="'SIDE ' + track.side"></span>
                                <span class="font-mono text-[10px] text-muted" x-text="jumlahSisi(track.side) + ' lagu'"></span>
                            </div>
                            <div class="mt-3 rounded-xl border border-line bg-[#faf6ec] p-4">
                                <div class="mb-3 flex items-center justify-between gap-2">
                                    <span class="font-mono text-[10px] font-bold tracking-wider text-teal" x-text="'TRACK ' + String(i + 1).padStart(2, '0')"></span>
                                    <div class="flex items-center gap-1 text-xs font-bold">
                                        <button type="button" @click="geser(i, -1)" :disabled="!bisaGeser(i, -1)" class="grid h-8 w-8 place-items-center rounded-full border border-line bg-paper disabled:opacity-30" aria-label="Naikkan urutan">↑</button>
                                        <button type="button" @click="geser(i, 1)" :disabled="!bisaGeser(i, 1)" class="grid h-8 w-8 place-items-center rounded-full border border-line bg-paper disabled:opacity-30" aria-label="Turunkan urutan">↓</button>
                                        <button type="button" class="ml-2 text-error" @click="hapus(i)">Remove ×</button>
                                    </div>
                                </div>
                                <input type="hidden" :name="`tracks[${i}][source_type]`" value="youtube">
                                <input type="hidden" :name="`tracks[${i}][side]`" :value="track.side">
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <label class="text-xs font-bold">Song title<input :name="`tracks[${i}][title]`" x-model="track.title" required class="field mt-1" placeholder="Song title"></label>
                                    <label class="text-xs font-bold">Artist<input :name="`tracks[${i}][artist]`" x-model="track.artist" required class="field mt-1" placeholder="Artist name"></label>
                                    <label class="text-xs font-bold">YouTube video ID<input :name="`tracks[${i}][source_id]`" x-model="track.source_id" required class="field mt-1 font-mono" placeholder="dQw4w9WgXcQ"></label>
                                    <label class="text-xs font-bold">Duration (seconds)<input :name="`tracks[${i}][duration_sec]`" x-model.number="track.duration_sec" type="number" min="0" class="field mt-1" placeholder="240"></label>
                                    <div class="sm:col-span-2"><span class="text-xs font-bold">Cassette side</span>
                                        <div class="mt-1 inline-flex overflow-hidden rounded-full border border-line text-xs font-bold">
                                            <button type="button" @click="track.side !== 'A' && ubahSisi(i, 'A')" class="px-4 py-2" :class="track.side === 'A' ? 'bg-ink text-paper' : 'bg-paper hover:bg-soft'">Side A</button>
                                            <button type="button" @click="track.side !== 'B' && ubahSisi(i, 'B')" class="px-4 py-2" :class="track.side === 'B' ? 'bg-ink text-paper' : 'bg-paper hover:bg-soft'">Side B</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="tambahKosong()" :disabled="penuh" class="btn-secondary mt-4 w-full disabled:opacity-40">＋ Add a track manually</button>
                    @foreach ($pesanLagu as $pesan)<p class="mt-2 text-xs text-error">{{ $pesan }}</p>@endforeach
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end" x-data="{ proses: false }" @submit.window="proses = true">
                    <a href="{{ route('shelf.index') }}" class="btn-secondary">Cancel</a>
                    <button class="btn-primary disabled:opacity-50" :disabled="proses"><span x-text="proses ? 'Saving…' : @js($editing ? 'Save changes' : 'Save to my shelf')">{{ $editing ? 'Save changes' : 'Save to my shelf' }}</span> <span>↗</span></button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
