<x-layouts.app title="Teman">
    <div x-data="{ tab: 'teman', tambah: @js($errors->has('email')) }">
        <p class="eyebrow mb-3">SIDE B / GOOD COMPANY</p>
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="h1">Teman</h1>
                <p class="lede">Musik lebih seru kalau saling berbagi.</p>
            </div>
            <button type="button" class="btn !px-8" @click="tambah = !tambah; $nextTick(() => tambah && $refs.email.focus())" :aria-expanded="tambah">+ Tambah teman</button>
        </div>

        @if (session('status'))<p class="banner pop-in mt-6 font-medium" role="status">{{ session('status') }}</p>@endif

        {{-- Tambah lewat email --}}
        <form x-show="tambah" x-cloak x-transition method="POST" action="{{ route('friends.store') }}" class="panel-sand mt-6 flex flex-col gap-3 sm:flex-row sm:items-start">
            @csrf
            <div class="flex-1">
                <label for="email" class="label">Email temanmu</label>
                <input id="email" name="email" x-ref="email" type="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="field mt-2 @error('email') !border-error @enderror">
                @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <button class="btn sm:mt-[30px]">Kirim permintaan <span class="arr">→</span></button>
        </form>

        <nav class="tabs mt-9" aria-label="Daftar teman">
            <button type="button" class="tab" :aria-current="tab === 'teman'" @click="tab = 'teman'">Teman saya ({{ $friends->count() }})</button>
            <button type="button" class="tab" :aria-current="tab === 'permintaan'" @click="tab = 'permintaan'">Permintaan ({{ $incoming->count() + $sent->count() }})</button>
        </nav>

        {{-- Permintaan masuk --}}
        <div class="mt-6 space-y-3">
            @foreach ($incoming as $req)
                <div class="banner pop-in flex flex-wrap items-center justify-between gap-4 !py-5">
                    <div>
                        <p class="text-base font-semibold">Ada teman baru buat bertukar mixtape.</p>
                        <p class="mt-1 text-xs">{{ $req->requester->name }} ingin berteman denganmu.</p>
                    </div>
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('friends.accept', $req) }}">@csrf @method('PATCH')<button class="btn !px-8">Terima</button></form>
                        <form method="POST" action="{{ route('friends.destroy', $req) }}">@csrf @method('DELETE')<button class="btn-secondary !px-8">Tolak</button></form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tab: teman saya --}}
        <div x-show="tab === 'teman'" class="mt-6">
            @forelse ($friends as $f)
                @php($teman = $f->other(auth()->id()))
                <div class="pop-in flex flex-wrap items-center justify-between gap-3 border-t border-line py-5 first:border-t-0" style="--d: {{ $loop->index * 0.05 }}s">
                    <div class="min-w-0">
                        <p class="truncate text-lg font-medium">{{ $teman->name }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $sharedCounts[$teman->id] ?? 0 }} kaset dibagikan · Teman</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <form method="POST" action="{{ route('friends.destroy', $f) }}" onsubmit="return confirm('Putuskan pertemanan dengan {{ addslashes($teman->name) }}?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-error hover:underline">Putuskan</button></form>
                        <a href="{{ route('friends.shelf', $teman) }}" class="btn-secondary !h-12 !px-8">Lihat rak <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            @empty
                <div class="panel-sand mt-3 text-center"><p class="font-hand text-3xl font-semibold">Belum ada teman di sini.</p><p class="mt-1 text-sm text-muted">Tekan “+ Tambah teman” dan kirim permintaan lewat email.</p></div>
            @endforelse
        </div>

        {{-- Tab: permintaan terkirim --}}
        <div x-show="tab === 'permintaan'" x-cloak class="mt-6">
            @forelse ($sent as $req)
                <div class="flex items-center justify-between gap-3 border-t border-line py-4 first:border-t-0">
                    <p class="text-sm"><span class="font-medium">{{ $req->addressee->name }}</span> <span class="text-xs text-muted">· menunggu diterima</span></p>
                    <form method="POST" action="{{ route('friends.destroy', $req) }}">@csrf @method('DELETE')<button class="text-xs font-semibold text-error hover:underline">Batalkan</button></form>
                </div>
            @empty
                <p class="text-sm text-muted">{{ $incoming->isEmpty() ? 'Tidak ada permintaan saat ini.' : 'Tidak ada permintaan yang kamu kirim.' }}</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
