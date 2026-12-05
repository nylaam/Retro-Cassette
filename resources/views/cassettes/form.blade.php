@php
    $editing = $cassette->exists;
    $awal = [
        'title' => old('title', $cassette->title ?? ''),
        'color' => old('color', $cassette->color ?: 'coral'),
        'note' => old('note', $cassette->note ?? ''),
        'visibility' => old('visibility', $cassette->visibility ?: 'private'),
        'tracks' => old('tracks', $editing
            ? $cassette->tracks->map(fn ($t) => [
                'title' => $t->title, 'artist' => $t->artist, 'duration_sec' => $t->duration_sec,
                'source_id' => $t->source_id, 'side' => $t->side,
            ])->all()
            : []),
    ];
    $warna = collect(\App\Models\Cassette::COLORS)->map(fn ($c, $key) => ['key' => $key] + $c)->values();
    $pesanLagu = collect($errors->getMessages())->filter(fn ($v, $k) => str_starts_with($k, 'tracks'))->flatten()->unique();
    // Kalau server menolak data, buka langkah yang bermasalah
    $langkahError = $pesanLagu->isNotEmpty() ? 2 : ($errors->hasAny(['title', 'color', 'note', 'visibility']) ? 1 : null);
@endphp
<x-layouts.app :title="$editing ? 'Edit kaset' : 'Buat kaset'">
    <div x-data="cassetteForm(@js(['awal' => $awal, 'colors' => $warna, 'editing' => $editing, 'errorStep' => $langkahError, 'labels' => collect(\App\Models\Cassette::VISIBILITIES)->map(fn ($v) => $v['label'])]))">
        {{-- Kembali --}}
        <template x-if="step === 1"><a href="{{ route('shelf.index') }}" class="link !text-xs">← Kembali ke rak</a></template>
        <template x-if="step > 1"><button type="button" class="link !text-xs" @click="kembali.aksi()">← <span x-text="kembali.teks"></span></button></template>

        <h1 class="h1 mt-8" x-text="judulHalaman">Mulai dari sebuah rasa.</h1>
        <p class="lede" x-text="subjudul">Kasih nama, pilih warna, lalu isi dengan lagu favoritmu.</p>

        {{-- Stepper --}}
        <ol class="mt-9 flex gap-5" x-show="stepperTampil" aria-label="Langkah">
            <template x-for="l in langkah" :key="l.n">
                <li class="flex-1">
                    <button type="button" class="step w-full" :aria-current="step === l.n ? 'step' : null" :disabled="!bolehKe(l.n)" @click="ke(l.n)">
                        <span x-text="String(l.n).padStart(2, '0')"></span>&nbsp;&nbsp;<span class="hidden sm:inline" x-text="l.nama"></span>
                        <span class="sm:hidden" x-show="step === l.n" x-text="l.nama"></span>
                    </button>
                </li>
            </template>
        </ol>

        <form method="POST" action="{{ $editing ? route('cassettes.update', $cassette) : route('cassettes.store') }}"
              class="mt-10" @submit="kirim()" @keydown.enter="if ($event.target.tagName !== 'TEXTAREA' && $event.target.type !== 'submit') $event.preventDefault()">
            @csrf
            @if ($editing) @method('PUT') @endif

            {{-- Nilai yang dikirim ke server (selalu ada, apa pun langkah yang tampil) --}}
            <input type="hidden" name="color" :value="color">
            <input type="hidden" name="visibility" :value="visibility">
            <template x-for="(track, i) in tracks" :key="track.uid">
                <div class="hidden">
                    <input type="hidden" :name="`tracks[${i}][source_type]`" value="youtube">
                    <input type="hidden" :name="`tracks[${i}][source_id]`" :value="track.source_id">
                    <input type="hidden" :name="`tracks[${i}][title]`" :value="track.title">
                    <input type="hidden" :name="`tracks[${i}][artist]`" :value="track.artist">
                    <input type="hidden" :name="`tracks[${i}][duration_sec]`" :value="track.duration_sec">
                    <input type="hidden" :name="`tracks[${i}][side]`" :value="track.side">
                </div>
            </template>

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-error/40 bg-error/5 px-4 py-3 text-sm text-error" role="alert">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- ===== Langkah 1: Detail kaset ===== --}}
            <div x-show="step === 1" class="grid gap-10 lg:grid-cols-[1fr_480px] lg:gap-[88px]">
                <div class="space-y-8">
                    <div>
                        <label for="title" class="label">Judul kaset *</label>
                        <input id="title" name="title" x-model="title" x-ref="judul" maxlength="40" required autocomplete="off" placeholder="mis. Senja di perjalanan" class="field mt-2.5">
                        <span class="help"><span x-text="title.length">0</span> / 40 karakter</span>
                    </div>

                    <fieldset>
                        <legend class="label">Warna kaset *</legend>
                        <div class="mt-3 flex gap-5" role="radiogroup">
                            <template x-for="c in colors" :key="c.key">
                                <button type="button" role="radio" :aria-checked="color === c.key" :aria-label="c.name" @click="color = c.key"
                                        class="grid h-[52px] w-[52px] place-items-center rounded-full transition duration-200 hover:scale-110"
                                        :class="color === c.key ? 'ring-[3px] ring-ink ring-offset-2 ring-offset-cream' : ''" :style="{ backgroundColor: c.hex }">
                                    <svg x-show="color === c.key" viewBox="0 0 20 20" class="h-5 w-5" fill="none" stroke="#fffcf5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5 8.5 15 16 6"/></svg>
                                </button>
                            </template>
                        </div>
                    </fieldset>

                    <div>
                        <label for="note" class="label">Catatan di label</label>
                        <textarea id="note" name="note" x-model="note" maxlength="200" rows="4" placeholder="Untuk sore yang ingin kuulang." class="field field-hand mt-2.5 resize-none !text-xl"></textarea>
                    </div>

                    <fieldset>
                        <legend class="label">Visibilitas</legend>
                        <div class="mt-3 grid gap-3 sm:grid-cols-3" role="radiogroup">
                            @foreach (\App\Models\Cassette::VISIBILITIES as $key => $v)
                                <button type="button" role="radio" :aria-checked="visibility === '{{ $key }}'" @click="visibility = '{{ $key }}'"
                                        class="rounded-lg border p-3.5 text-left transition duration-200"
                                        :class="visibility === '{{ $key }}' ? 'border-teal bg-lcd' : 'border-line bg-paper hover:border-teal'">
                                    <span class="flex items-center gap-2 text-sm font-medium">
                                        <span class="grid h-3.5 w-3.5 place-items-center rounded-full border border-ink"><span class="h-2 w-2 rounded-full bg-ink" x-show="visibility === '{{ $key }}'"></span></span>{{ $v['label'] }}
                                    </span>
                                    <span class="mt-3 block text-xs text-muted">{{ $v['hint'] }}</span>
                                </button>
                            @endforeach
                        </div>
                        <span class="help">Default privat. Hanya kamu yang dapat mengubah kaset ini.</span>
                    </fieldset>

                    <div class="space-y-3">
                        @if ($editing)
                            <button type="submit" class="btn w-full" :disabled="sedangKirim || !judulValid"><span x-text="sedangKirim ? 'Menyimpan…' : 'Simpan perubahan'">Simpan perubahan</span></button>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <button type="button" class="btn-secondary" @click="ke(2)">Atur daftar lagu</button>
                                <button type="button" class="btn-secondary" @click="$dispatch('hapus-kaset')">Hapus kaset</button>
                            </div>
                        @else
                            <button type="button" class="btn w-full" :disabled="!judulValid" @click="lanjut()">Lanjut: tambah lagu <span class="arr">→</span></button>
                        @endif
                    </div>
                </div>

                {{-- Live preview --}}
                <aside class="panel-sand self-start" aria-label="Pratinjau kaset">
                    <p class="eyebrow">LIVE PREVIEW / SISI A</p>
                    <div class="mx-auto mt-9 w-full max-w-[384px] transition duration-300"><x-cassette-svg :live="true" /></div>
                    <p class="mt-9 min-h-[46px] font-hand text-[30px] font-semibold leading-[46px]" x-text="note || 'Untuk sore yang ingin kuulang.'"></p>
                    <p class="mt-5 text-sm leading-5 text-muted">Warna dan labelmu ikut tampil<br>di rak dan tape player.</p>
                </aside>
            </div>

            {{-- ===== Langkah 2: Tambah lagu ===== --}}
            <div x-show="step === 2" x-cloak class="grid gap-10 lg:grid-cols-[1fr_480px] lg:gap-[88px]">
                <div>
                    <div class="space-y-5" @keydown.enter.prevent="tambahLagu()">
                        <div>
                            <label for="draf-url" class="label">Link atau ID video YouTube *</label>
                            <input id="draf-url" x-ref="url" x-model="draf.url" autocomplete="off" inputmode="url" placeholder="https://www.youtube.com/watch?v=…" class="field mt-2.5">
                            <span class="help">Buka lagunya di YouTube, salin link-nya, lalu tempel di sini.</span>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div><label for="draf-judul" class="label">Judul lagu *</label><input id="draf-judul" x-model="draf.title" maxlength="255" class="field mt-2.5" placeholder="Sampai Jadi Debu"></div>
                            <div><label for="draf-artis" class="label">Artis *</label><input id="draf-artis" x-model="draf.artist" maxlength="255" class="field mt-2.5" placeholder="Banda Neira"></div>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div><label for="draf-durasi" class="label">Durasi</label><input id="draf-durasi" x-model="draf.durasi" inputmode="numeric" class="field mt-2.5" placeholder="3:45"><span class="help">Opsional, format menit:detik.</span></div>
                            <div>
                                <span class="label">Masuk ke</span>
                                <div class="mt-2.5 grid grid-cols-2 gap-2" role="radiogroup">
                                    @foreach (['A', 'B'] as $s)
                                        <button type="button" role="radio" :aria-checked="draf.side === '{{ $s }}'" @click="draf.side = '{{ $s }}'" class="h-11 rounded-lg border text-sm font-medium transition"
                                                :class="draf.side === '{{ $s }}' ? 'border-teal bg-lcd' : 'border-line bg-paper hover:border-teal'">Sisi {{ $s }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <p x-show="pesanDraf" x-cloak class="error" role="alert" x-text="pesanDraf"></p>
                        <button type="button" class="btn-secondary w-full" @click="tambahLagu()" :disabled="penuh">+ Tambahkan ke kaset</button>
                    </div>
                    <button type="button" class="btn mt-10 w-full" @click="lanjut()">Lanjut: urutan &amp; sisi <span class="arr">→</span></button>
                </div>

                <aside class="panel-sand self-start">
                    <div class="flex items-center justify-between"><p class="eyebrow">LAGU DI KASET</p><span class="font-mono text-xs text-muted"><span x-text="tracks.length">0</span> / 30</span></div>
                    <p x-show="!tracks.length" class="mt-6 font-hand text-[28px] font-semibold leading-9">Belum ada lagu.<br>Tempel link pertamamu.</p>
                    <ol class="mt-4 divide-y divide-line">
                        <template x-for="track in tracks" :key="track.uid">
                            <li class="flex items-center gap-3 py-3 pop-in">
                                <span class="rounded bg-paper px-1.5 py-0.5 font-mono text-[10px] font-bold text-teal" x-text="track.side"></span>
                                <span class="min-w-0 flex-1 truncate text-sm"><span class="font-medium" x-text="track.title"></span> <span class="text-muted" x-text="'— ' + track.artist"></span></span>
                                <button type="button" class="text-xs font-semibold text-error hover:underline" @click="hapus(track)" :aria-label="'Hapus ' + track.title">Hapus</button>
                            </li>
                        </template>
                    </ol>
                </aside>
            </div>

            {{-- ===== Langkah 3: Urutan & sisi ===== --}}
            <div x-show="step === 3" x-cloak>
                <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
                    @foreach (['A', 'B'] as $s)
                        <section>
                            <p class="eyebrow">SISI {{ $s }} / <span x-text="durasi(detikSisi('{{ $s }}'))"></span></p>
                            <p x-show="!daftarSisi('{{ $s }}').length" class="mt-4 rounded-lg bg-soft px-4 py-6 text-center text-sm text-muted">Belum ada lagu di sisi {{ $s }}.</p>
                            <ol class="mt-3 divide-y divide-line border-y border-line empty:hidden">
                                <template x-for="(track, n) in daftarSisi('{{ $s }}')" :key="track.uid">
                                    <li class="flex items-center gap-3 py-3">
                                        <span class="w-6 font-mono text-xs text-muted" x-text="String(n + 1).padStart(2, '0')"></span>
                                        <span class="min-w-0 flex-1 truncate text-sm"><span class="font-medium" x-text="track.title"></span> <span class="text-muted" x-text="'— ' + track.artist"></span></span>
                                        <span class="font-mono text-xs text-muted" x-text="durasi(track.duration_sec)"></span>
                                        <span class="flex shrink-0 gap-1.5">
                                            <button type="button" class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-paper text-sm transition hover:border-teal disabled:opacity-30" :disabled="!bisaGeser(track, -1)" @click="geser(track, -1)" aria-label="Naikkan urutan">↑</button>
                                            <button type="button" class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-paper text-sm transition hover:border-teal disabled:opacity-30" :disabled="!bisaGeser(track, 1)" @click="geser(track, 1)" aria-label="Turunkan urutan">↓</button>
                                            <button type="button" class="h-9 rounded-lg border border-line bg-paper px-3 text-xs font-semibold transition hover:border-teal" @click="ubahSisi(track)" x-text="'→ Sisi ' + (track.side === 'A' ? 'B' : 'A')"></button>
                                            <button type="button" class="h-9 px-2 text-xs font-semibold text-error hover:underline" @click="hapus(track)" aria-label="Hapus lagu">Hapus</button>
                                        </span>
                                    </li>
                                </template>
                            </ol>
                        </section>
                    @endforeach
                </div>
                <div class="mt-10 flex flex-wrap gap-3">
                    <button type="button" class="btn-secondary" @click="ke(2)">+ Tambah lagu lagi</button>
                    <button type="button" class="btn min-w-[280px] flex-1 sm:flex-none" @click="lanjut()">Lanjut: simpan <span class="arr">→</span></button>
                </div>
            </div>

            {{-- ===== Langkah 4: Simpan ===== --}}
            <div x-show="step === 4" x-cloak class="grid gap-10 lg:grid-cols-[600px_1fr] lg:gap-[80px]">
                <section class="panel-sand !p-8 sm:!p-[26px]">
                    <div class="mx-auto mt-6 w-full max-w-[480px]"><x-cassette-svg :live="true" /></div>
                    <p class="mt-10 min-h-[46px] font-hand text-[32px] font-semibold leading-[46px]" x-text="note || 'Untuk sore yang ingin kuulang.'"></p>
                </section>
                <section>
                    <h2 class="font-mono text-[30px] font-bold leading-[44px] tracking-[-.03em] sm:text-[32px]" x-text="title"></h2>
                    <div class="mt-5 flex flex-wrap items-center gap-4 text-sm text-muted">
                        <span class="badge" :class="visibility === 'private' ? 'badge-private' : 'badge-shared'" x-text="labels[visibility]"></span>
                        <span x-text="tracks.length + ' lagu · ' + durasi(totalDetik) + ' · ' + namaWarna"></span>
                    </div>
                    @foreach (['A', 'B'] as $s)
                        <div class="mt-8" x-show="daftarSisi('{{ $s }}').length">
                            <p class="eyebrow">SISI {{ $s }} / <span x-text="durasi(detikSisi('{{ $s }}'))"></span></p>
                            <ol class="mt-4 space-y-1.5">
                                <template x-for="(track, n) in daftarSisi('{{ $s }}')" :key="track.uid"><li><span x-text="String(n + 1).padStart(2, '0')"></span>&nbsp; <span x-text="track.title + ' — ' + track.artist"></span></li></template>
                            </ol>
                        </div>
                    @endforeach
                    <p x-show="!tracks.length" class="mt-8 rounded-lg bg-soft px-4 py-4 text-sm text-muted">Belum ada lagu. Kamu tetap bisa menyimpannya dan mengisinya nanti.</p>

                    <p class="mt-10 text-xs leading-[19px] text-muted" x-text="visibility === 'private' ? 'Hanya kamu yang dapat melihat dan mengubah kaset ini. Kamu bisa mengubah visibilitas nanti.' : 'Kaset ini bisa dilihat dan diputar ' + (visibility === 'friends' ? 'teman-temanmu' : 'semua user') + '. Hanya kamu yang dapat mengubahnya.'"></p>
                    <button class="btn mt-8 w-full" :disabled="sedangKirim || !judulValid"><span x-text="sedangKirim ? 'Menyimpan…' : (editing ? 'Simpan perubahan' : 'Simpan ke rak')">Simpan ke rak</span> <span class="arr">→</span></button>
                    <p class="mt-4 text-xs text-muted">{{ $editing ? 'Perubahan langsung tampil di rakmu.' : 'Kaset akan muncul paling depan di rakmu.' }}</p>
                </section>
            </div>
        </form>

        {{-- Konfirmasi hapus (mode edit) --}}
        @if ($editing)
            <div x-data="{ buka: false }" @hapus-kaset.window="buka = true" @keydown.escape.window="buka = false">
                <div x-cloak x-show="buka" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-ink/50 px-4" role="dialog" aria-modal="true" aria-labelledby="judul-hapus">
                    <div class="w-full max-w-md rounded-2xl bg-paper p-7 shadow-xl" @click.outside="buka = false">
                        <p class="eyebrow">YAKIN?</p>
                        <h2 id="judul-hapus" class="mt-2 font-mono text-xl font-bold">Hapus kaset ini?</h2>
                        <p class="mt-3 text-sm leading-6 text-muted">“{{ $cassette->title }}” beserta lagunya akan dihapus permanen. Ini tidak bisa dibatalkan.</p>
                        <form method="POST" action="{{ route('cassettes.destroy', $cassette) }}" class="mt-7 flex justify-end gap-3" x-data="{ proses: false }" @submit="proses = true">
                            @csrf @method('DELETE')
                            <button type="button" class="btn-secondary" @click="buka = false">Batal</button>
                            <button class="btn-danger" :disabled="proses" x-text="proses ? 'Menghapus…' : 'Ya, hapus'">Ya, hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
