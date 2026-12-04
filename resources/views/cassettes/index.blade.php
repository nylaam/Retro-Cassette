@php
    $labels = ['private' => 'PRIVATE', 'friends' => 'FRIENDS', 'public' => 'PUBLIC'];
    $filter = is_string(request('filter')) && array_key_exists(request('filter'), $labels) ? request('filter') : 'all';
    $visible = $filter === 'all' ? $cassettes : $cassettes->where('visibility', $filter);
    $tabs = ['all' => 'All tapes'] + collect($labels)->map(fn ($l) => ucfirst(strtolower($l)))->all();
    $durasi = fn ($detik) => floor(round($detik ?? 0) / 60).':'.str_pad(round($detik ?? 0) % 60, 2, '0', STR_PAD_LEFT);
@endphp
<x-layouts.app title="My cassette shelf">
    <section class="mx-auto max-w-[1240px] px-4 pb-8 pt-10 lg:px-8 lg:pt-14" x-data="{ hapus: null }">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">YOUR LITTLE CORNER OF MUSIC · VOL. 01</p>
                <h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em] sm:text-5xl">The cassette shelf<span class="text-coral">.</span></h1>
                <p class="mt-3 max-w-lg text-sm leading-6 text-muted">Every tape holds a mood, a memory, or someone you thought of. Pick one and press play.</p>
            </div>
            <a href="{{ route('cassettes.create') }}" class="btn-primary self-start md:self-auto"><span class="text-lg">＋</span> Make a cassette</a>
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-3">
            <div class="flex flex-wrap gap-2">
                @foreach ($tabs as $key => $nama)
                    @php($jumlah = $key === 'all' ? $cassettes->count() : $cassettes->where('visibility', $key)->count())
                    <a href="{{ $key === 'all' ? route('shelf.index') : route('shelf.index', ['filter' => $key]) }}"
                       class="rounded-full px-4 py-2 text-xs font-bold {{ $filter === $key ? 'bg-ink text-paper' : 'text-muted hover:bg-soft' }}">{{ $nama }} <span class="ml-1 opacity-60">{{ $jumlah }}</span></a>
                @endforeach
            </div>
            <span class="font-mono text-[10px] tracking-wider text-muted">LATEST FIRST ↘</span>
        </div>

        @if ($cassettes->isEmpty())
            <div class="panel mt-8 flex flex-col items-center px-6 py-14 text-center">
                <div class="mb-5 w-52"><x-cassette-svg color="coral" title="Your first mixtape" /></div>
                <p class="font-hand text-4xl font-bold">A blank tape, a thousand possibilities.</p>
                <p class="mt-2 text-sm text-muted">Start collecting the songs that sound like you.</p>
                <a href="{{ route('cassettes.create') }}" class="btn-primary mt-6">Create your first tape</a>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($visible->values() as $i => $tape)
                    <article class="group panel overflow-hidden p-5 transition duration-300 hover:-translate-y-1 hover:shadow-[0_9px_0_#d8cfbd]">
                        <div class="flex items-center justify-between">
                            <span class="eyebrow">SIDE A / NO. {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="rounded-full bg-soft px-3 py-1 font-mono text-[9px] font-bold tracking-wider text-muted">{{ $labels[$tape->visibility] ?? 'PRIVATE' }}</span>
                        </div>
                        <a href="{{ route('cassettes.show', $tape) }}" class="mt-5 block" aria-label="Play {{ $tape->title }}"><x-cassette-svg :color="$tape->color" :title="$tape->title" /></a>
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 class="truncate text-lg font-extrabold">{{ $tape->title }}</h2>
                                <p class="mt-1 text-xs text-muted">{{ $tape->tracks_count }} tracks <span class="mx-1">·</span> {{ $durasi($tape->tracks_sum_duration_sec) }}</p>
                            </div>
                            <a href="{{ route('cassettes.show', $tape) }}" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-teal text-lg text-paper transition group-hover:rotate-[-12deg]">▶</a>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                            <a href="{{ route('cassettes.edit', $tape) }}" class="text-xs font-bold text-teal hover:underline">Edit tape</a>
                            <button type="button" class="text-xs font-semibold text-error hover:underline"
                                @click="hapus = { judul: @js($tape->title), url: @js(route('cassettes.destroy', $tape)) }">Remove</button>
                        </div>
                    </article>
                @endforeach

                <a href="{{ route('cassettes.create') }}" class="flex min-h-[300px] flex-col items-center justify-center rounded-[18px] border-2 border-dashed border-[#c9c0ad] bg-[#f1eadb]/70 p-8 text-center transition hover:border-teal hover:bg-[#eae3d2]">
                    <span class="grid h-14 w-14 place-items-center rounded-full border border-line bg-paper text-3xl text-teal">＋</span>
                    <span class="mt-5 font-hand text-3xl font-bold">One more for the shelf?</span>
                    <span class="mt-2 text-xs text-muted">Make a new soundtrack for a new chapter.</span>
                </a>
            </div>
        @endif

        {{-- Modal konfirmasi hapus --}}
        <div x-cloak x-show="hapus" x-transition.opacity @keydown.escape.window="hapus = null"
             class="fixed inset-0 z-50 grid place-items-center bg-ink/50 px-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-md overflow-hidden rounded-[18px] bg-paper p-7 shadow-xl" @click.outside="hapus = null">
                <p class="eyebrow">ARE YOU SURE?</p>
                <h2 class="mt-2 font-mono text-xl font-bold">Retire this tape?</h2>
                <p class="mt-3 text-sm leading-6 text-muted">“<span x-text="hapus?.judul"></span>” and its tracks will be permanently deleted. This can't be undone.</p>
                <form method="POST" :action="hapus?.url" class="mt-7 flex justify-end gap-3" x-data="{ proses: false }" @submit="proses = true">
                    @csrf @method('DELETE')
                    <button type="button" class="btn-secondary" @click="hapus = null">Keep it</button>
                    <button class="btn-danger" :disabled="proses" x-text="proses ? 'Removing…' : 'Yes, remove'">Yes, remove</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
