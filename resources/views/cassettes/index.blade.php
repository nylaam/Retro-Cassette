@php
    $filter = is_string(request('filter')) && array_key_exists(request('filter'), \App\Models\Cassette::VISIBILITIES) ? request('filter') : 'all';
    $tampil = $filter === 'all' ? $cassettes : $cassettes->where('visibility', $filter)->values();
    $jumlah = $cassettes->count();
    $tabs = ['all' => 'Semua'] + collect(\App\Models\Cassette::VISIBILITIES)->map(fn ($v) => $v['label'])->all();
    $dibuatTerakhir = session('status');
@endphp
<x-layouts.app title="Rak kaset saya">
    @if ($dibuatTerakhir)
        <p class="mb-3 flex items-center gap-1.5 font-mono text-[10px] font-bold uppercase tracking-[.04em] pop-in" role="status"><span aria-hidden="true">✓</span> {{ $dibuatTerakhir }}</p>
    @else
        <p class="eyebrow mb-3">THE COLLECTION / VOL. {{ str_pad($jumlah, 2, '0', STR_PAD_LEFT) }}</p>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="h1">Rak kaset saya.</h1>
            @if ($jumlah)
                <p class="lede">{{ $jumlah }} kaset. {{ $jumlah === 1 ? 'Cerita pertamamu sudah direkam.' : $jumlah.' cerita yang layak diputar lagi.' }}</p>
            @endif
        </div>
        @if ($jumlah)<a href="{{ route('cassettes.create') }}" class="btn !px-10">+ Kaset baru</a>@endif
    </div>

    @if ($cassettes->isEmpty())
        <section class="panel-sand pop-in mx-auto mt-14 max-w-[840px] !p-8 sm:!p-[38px]">
            <div class="mx-auto w-[320px] max-w-full"><x-cassette-svg color="mustard" title="Your first mixtape" /></div>
            <div class="mx-auto mt-10 max-w-[640px]">
                <h2 class="font-mono text-[32px] font-bold leading-[52px] tracking-[-.03em] sm:text-[36px]">Cerita pertamamu<br>belum direkam.</h2>
                <p class="mt-3 text-base leading-[22px] text-muted">Mulai dari satu lagu yang kamu suka.<br>Sisanya, biar kenangan yang memilih.</p>
                <a href="{{ route('cassettes.create') }}" class="btn mt-8 w-full">+ Buat kaset pertama</a>
            </div>
        </section>
    @else
        <nav class="tabs mt-10" aria-label="Filter kaset">
            @foreach ($tabs as $key => $nama)
                @php($n = $key === 'all' ? $jumlah : $cassettes->where('visibility', $key)->count())
                <a href="{{ $key === 'all' ? route('shelf.index') : route('shelf.index', ['filter' => $key]) }}" class="tab" @if($filter === $key) aria-current="true" @endif>{{ $nama }} ({{ $n }})</a>
            @endforeach
            <span class="ml-auto pb-3 text-xs text-muted">Terbaru ↓</span>
        </nav>

        <div class="mt-7 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tampil as $i => $tape)
                <x-cassette-card :tape="$tape" :delay="$i * 0.06" />
            @endforeach

            <a href="{{ route('cassettes.create') }}" class="pop-in flex min-h-[336px] flex-col justify-between rounded-xl bg-soft p-7 transition duration-300 hover:-translate-y-1" style="--d: {{ $tampil->count() * 0.06 }}s">
                <span class="mx-auto mt-14 text-[40px] leading-none text-teal">+</span>
                <span class="font-hand text-[26px] font-semibold leading-9">Masih ada ruang<br>untuk cerita baru.</span>
                <span class="btn-secondary w-full">Bikin kaset <span aria-hidden="true">→</span></span>
            </a>
        </div>

        @if ($tampil->isEmpty())
            <p class="mt-6 text-sm text-muted">Belum ada kaset dengan visibilitas ini.</p>
        @endif
    @endif
</x-layouts.app>
