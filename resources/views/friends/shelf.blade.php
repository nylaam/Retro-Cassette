@php($durasi = fn ($detik) => floor(round($detik ?? 0) / 60).':'.str_pad(round($detik ?? 0) % 60, 2, '0', STR_PAD_LEFT))
<x-layouts.app :title="'Rak '.$friend->name">
    <section class="mx-auto max-w-[1240px] px-4 pb-8 pt-10 lg:px-8 lg:pt-14">
        <a href="{{ route('friends.index') }}" class="text-xs font-bold text-muted hover:text-teal">← BACK TO FRIENDS</a>
        <p class="eyebrow mt-5">FRIEND'S SHELF</p>
        <h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em] sm:text-5xl">Rak {{ $friend->name }}<span class="text-coral">.</span></h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-muted">Hanya kaset yang dibagikan ke publik atau ke teman yang tampil di sini.</p>

        @if ($cassettes->isEmpty())
            <div class="panel mt-8 flex flex-col items-center px-6 py-14 text-center">
                <div class="mb-5 w-52"><x-cassette-svg color="teal" title="Rak masih kosong" /></div>
                <p class="font-hand text-4xl font-bold">Belum ada kaset yang dibagikan.</p>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($cassettes as $tape)
                    <article class="group panel overflow-hidden p-5 transition duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <span class="eyebrow">SIDE A / NO. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="rounded-full bg-soft px-3 py-1 font-mono text-[9px] font-bold tracking-wider text-muted">{{ strtoupper($tape->visibility) }}</span>
                        </div>
                        <a href="{{ route('cassettes.show', $tape) }}" class="mt-5 block" aria-label="Play {{ $tape->title }}"><x-cassette-svg :color="$tape->color" :title="$tape->title" /></a>
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <div class="min-w-0"><h2 class="truncate text-lg font-extrabold">{{ $tape->title }}</h2><p class="mt-1 text-xs text-muted">{{ $tape->tracks_count }} tracks <span class="mx-1">·</span> {{ $durasi($tape->tracks_sum_duration_sec) }}</p></div>
                            <a href="{{ route('cassettes.show', $tape) }}" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-teal text-lg text-paper transition group-hover:rotate-[-12deg]">▶</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
