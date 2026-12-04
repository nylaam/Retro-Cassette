<x-layouts.app title="Friends">
    <section class="mx-auto max-w-[900px] px-4 pb-14 pt-10 lg:px-8 lg:pt-14">
        <p class="eyebrow">SIDE B / GOOD COMPANY</p>
        <h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em] sm:text-5xl">Friends<span class="text-coral">.</span></h1>
        <p class="mt-3 max-w-lg text-sm leading-6 text-muted">Musik lebih seru kalau saling berbagi. Tambahkan teman lewat email, lalu lihat kaset yang mereka bagikan.</p>

        @if (session('status'))
            <p class="mt-6 rounded-xl bg-lcd px-4 py-3 text-sm font-semibold text-dark">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('friends.store') }}" class="panel mt-8 flex flex-col gap-3 p-5 sm:flex-row sm:items-end">
            @csrf
            <div class="flex-1">
                <label for="email" class="block text-sm font-bold">Tambah teman lewat email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="field mt-2">
                @error('email')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
            </div>
            <button class="btn-primary">＋ Kirim permintaan</button>
        </form>

        @if ($incoming->isNotEmpty())
            <div class="mt-8">
                <p class="eyebrow">PERMINTAAN MASUK · {{ $incoming->count() }}</p>
                <div class="mt-3 space-y-3">
                    @foreach ($incoming as $req)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-lcd/70 px-5 py-4">
                            <div><p class="font-bold">{{ $req->requester->name }}</p><p class="text-xs text-dark/70">ingin berteman denganmu · {{ $req->requester->email }}</p></div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('friends.accept', $req) }}">@csrf @method('PATCH')<button class="btn-primary !px-5 !py-2.5">Terima</button></form>
                                <form method="POST" action="{{ route('friends.destroy', $req) }}">@csrf @method('DELETE')<button class="btn-secondary !py-2.5">Tolak</button></form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-8">
            <p class="eyebrow">TEMAN SAYA · {{ $friends->count() }}</p>
            @forelse ($friends as $f)
                @php($teman = $f->other(auth()->id()))
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line py-4">
                    <div><p class="font-bold">{{ $teman->name }}</p><p class="text-xs text-muted">{{ $teman->email }}</p></div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('friends.shelf', $teman) }}" class="btn-secondary !py-2.5">Lihat rak →</a>
                        <form method="POST" action="{{ route('friends.destroy', $f) }}" onsubmit="return confirm('Putuskan pertemanan dengan {{ addslashes($teman->name) }}?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-error hover:underline">Hapus</button></form>
                    </div>
                </div>
            @empty
                <div class="panel mt-3 px-6 py-10 text-center"><p class="font-hand text-3xl font-bold">Belum ada teman di sini.</p><p class="mt-1 text-xs text-muted">Kirim permintaan lewat email di atas.</p></div>
            @endforelse
        </div>

        @if ($sent->isNotEmpty())
            <div class="mt-8">
                <p class="eyebrow">MENUNGGU DITERIMA · {{ $sent->count() }}</p>
                @foreach ($sent as $req)
                    <div class="flex items-center justify-between gap-3 border-b border-line py-3">
                        <span class="text-sm">{{ $req->addressee->name }} <span class="text-xs text-muted">· {{ $req->addressee->email }}</span></span>
                        <form method="POST" action="{{ route('friends.destroy', $req) }}">@csrf @method('DELETE')<button class="text-xs font-semibold text-error hover:underline">Batalkan</button></form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
