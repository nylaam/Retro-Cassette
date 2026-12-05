<x-layouts.guest title="Daftar" eyebrow="SIDE A / START HERE" heading="Cerita baru,<br>kaset baru." sub="Buat akun dan rekam kenangan pertamamu."
    color="purple" label="A new side of you" footnote="Dengan mendaftar, kamu menyetujui ketentuan dan kebijakan privasi RetroVibeCassette.">
    <form method="POST" action="{{ route('register') }}" class="space-y-4" x-data="{ proses: false }" @submit="proses = true">
        @csrf
        <x-field name="name" label="Nama" hint="Nama yang tampil di rakmu" required autofocus autocomplete="name" />
        <x-field name="email" label="Email" type="email" hint="Gunakan email aktifmu" required autocomplete="username" />
        <x-field name="password" label="Kata sandi" type="password" :toggle="true" hint="Minimal 8 karakter" required minlength="8" autocomplete="new-password" />
        <button class="btn w-full" :disabled="proses"><span x-text="proses ? 'Membuat akun…' : 'Buat akun'">Buat akun</span> <span class="arr">→</span></button>
        <p class="pt-2 text-sm"><span class="font-semibold text-teal">Sudah punya akun?</span> <a href="{{ route('login') }}" class="link">Masuk</a></p>
    </form>
</x-layouts.guest>
