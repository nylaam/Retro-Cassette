@php($nama = strtok($friend->name, ' '))
<x-layouts.app :title="'Rak '.$nama">
    <p class="eyebrow mb-3">SIDE B / FRIEND'S COLLECTION</p>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="h1">Rak {{ $nama }}</h1>
            <p class="lede">Kaset yang dibagikan {{ $friend->name }} untukmu.</p>
        </div>
        <span class="btn-secondary pointer-events-none !px-8"><span aria-hidden="true">✓</span> Berteman</span>
    </div>

    <p class="banner mt-8 !py-4">Rak teman · hanya lihat dan putar. Kaset privat tidak ditampilkan.</p>

    @if ($cassettes->isEmpty())
        <div class="panel-sand mx-auto mt-12 max-w-[640px] text-center">
            <div class="mx-auto w-60"><x-cassette-svg color="teal" title="Rak masih kosong" /></div>
            <p class="mt-6 font-hand text-4xl font-semibold">Belum ada kaset yang dibagikan.</p>
        </div>
    @else
        <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($cassettes as $tape)
                <x-cassette-card :tape="$tape" :owner="false" :by="$nama" :delay="$loop->index * 0.06" />
            @endforeach
        </div>
    @endif
    <a href="{{ route('friends.index') }}" class="link mt-10 inline-block !text-xs">← Kembali ke teman</a>
</x-layouts.app>
