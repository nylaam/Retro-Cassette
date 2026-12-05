@php
    $bergabung = $user->created_at?->locale('id')->translatedFormat('F Y');
@endphp
<x-layouts.app title="Profil & pengaturan">
    <p class="eyebrow mb-3">SIDE B / YOUR CORNER</p>
    <h1 class="h1">Profil &amp; pengaturan</h1>
    <p class="lede">Ruang kecil untuk semua tentangmu.</p>

    @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
        <p class="banner pop-in mt-6 font-medium" role="status">Perubahan berhasil disimpan.</p>
    @endif

    <div class="mt-10 grid gap-10 lg:grid-cols-[360px_680px] lg:gap-[48px]">
        {{-- Kartu profil --}}
        <aside class="panel-sand flex min-h-[500px] flex-col self-start !p-6">
            <p class="eyebrow !text-[10px] uppercase">{{ $user->name }}</p>
            <p class="mt-3 font-hand text-[26px] font-semibold leading-8">Penjaga kenangan.</p>
            <p class="mt-3 text-sm text-muted">{{ $cassetteCount }} kaset &nbsp;/&nbsp; {{ $friendCount }} teman</p>
            <div class="mt-auto pt-12"><x-cassette-svg :color="$latestCassette?->color ?? 'purple'" :title="$latestCassette?->title ?? 'My little collection'" /></div>
            <p class="mt-10 text-xs text-muted">Bergabung {{ $bergabung }}</p>
        </aside>

        <div class="space-y-14">
            {{-- Informasi akun --}}
            <section>
                <h2 class="text-xl font-medium">Informasi akun</h2>
                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-5" x-data="{ proses: false }" @submit="proses = true">
                    @csrf @method('PATCH')
                    <x-field name="name" label="Nama" :value="$user->name" hint="Tampil di rak dan daftar teman" required autocomplete="name" />
                    <x-field name="email" label="Email" type="email" :value="$user->email" hint="Email untuk masuk dan pemulihan akun" required autocomplete="username" />
                    @if ($mustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="text-sm">Emailmu belum diverifikasi. <button form="kirim-verifikasi" class="link">Kirim ulang email verifikasi.</button></p>
                        @if (session('status') === 'verification-link-sent')<p class="text-sm font-semibold text-teal">Tautan verifikasi baru sudah dikirim.</p>@endif
                    @endif
                    <button class="btn w-full" :disabled="proses">Simpan perubahan</button>
                </form>
                <form id="kirim-verifikasi" method="POST" action="{{ route('verification.send') }}">@csrf</form>
            </section>

            {{-- Preferensi pemutar --}}
            <section x-data="prefs">
                <h2 class="text-xl font-medium">Preferensi pemutar</h2>
                <dl class="mt-3 divide-y divide-line">
                    <div class="flex items-center justify-between py-5"><dt>Suara klik tombol</dt><dd><button type="button" class="link !text-xs" @click="ubahKlik()" x-text="labelKlik">Nonaktif</button></dd></div>
                    <div class="flex items-center justify-between py-5"><dt>Kurangi animasi</dt><dd><button type="button" class="link !text-xs" @click="ubahGerak()" x-text="labelGerak">Ikuti sistem</button></dd></div>
                </dl>
                <p class="help">Pilihan ini tersimpan di browser ini.</p>
            </section>

            {{-- Kata sandi --}}
            <section>
                <h2 class="text-xl font-medium">Kata sandi</h2>
                <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-5">
                    @csrf @method('PUT')
                    <x-field name="current_password" label="Kata sandi saat ini" type="password" :toggle="true" bag="updatePassword" autocomplete="current-password" />
                    <x-field name="password" label="Kata sandi baru" type="password" :toggle="true" bag="updatePassword" hint="Minimal 8 karakter" autocomplete="new-password" />
                    <x-field name="password_confirmation" label="Ulangi kata sandi baru" type="password" :toggle="true" bag="updatePassword" autocomplete="new-password" />
                    <button class="btn-secondary w-full">Ubah kata sandi</button>
                </form>
            </section>

            {{-- Keluar & hapus akun --}}
            <section x-data="{ buka: @js($errors->userDeletion->isNotEmpty()) }" x-init="$watch('buka', v => v && $nextTick(() => $refs.pw?.focus()))">
                <div class="flex flex-wrap gap-5">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-secondary !px-12">Keluar akun</button></form>
                    <button type="button" class="btn-secondary !px-12" @click="buka = true">Hapus akun</button>
                </div>

                <div x-cloak x-show="buka" x-transition.opacity @keydown.escape.window="buka = false" class="fixed inset-0 z-50 grid place-items-center bg-ink/50 px-4" role="dialog" aria-modal="true" aria-labelledby="judul-hapus-akun">
                    <form method="POST" action="{{ route('profile.destroy') }}" class="w-full max-w-md rounded-2xl bg-paper p-7 shadow-xl" @click.outside="buka = false">
                        @csrf @method('DELETE')
                        <p class="eyebrow">YAKIN?</p>
                        <h2 id="judul-hapus-akun" class="mt-2 font-mono text-xl font-bold">Hapus akunmu?</h2>
                        <p class="mt-3 text-sm leading-6 text-muted">Semua kaset dan datamu akan dihapus permanen dan tidak bisa dikembalikan. Masukkan kata sandi untuk mengonfirmasi.</p>
                        <x-field name="password" label="Kata sandi" type="password" bag="userDeletion" placeholder="Kata sandi" class="mt-5" x-ref="pw" />
                        <div class="mt-6 flex justify-end gap-3"><button type="button" class="btn-secondary" @click="buka = false">Batal</button><button class="btn-danger">Hapus akun</button></div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
