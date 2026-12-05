<x-layouts.guest title="Masuk" eyebrow="SIDE B / WELCOME BACK" heading="Balik ke rakmu." sub="Lagu-lagu favoritmu sudah menunggu."
    color="teal" label="Welcome back, old friend" footnote="Mixtape-mu tetap aman dan hanya milikmu.">
    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ proses: false }" @submit="proses = true">
        @csrf
        <x-field name="email" label="Email" type="email" hint="Gunakan email aktifmu" required autofocus autocomplete="username" />
        <x-field name="password" label="Kata sandi" type="password" :toggle="true" required autocomplete="current-password" />
        <div class="flex items-center justify-between gap-4">
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" class="rounded border-line text-teal focus:ring-teal"> Ingat saya</label>
            @if ($canResetPassword)<a href="{{ route('password.request') }}" class="link">Lupa kata sandi?</a>@endif
        </div>
        <button class="btn w-full" :disabled="proses"><span x-text="proses ? 'Masuk…' : 'Masuk ke rak saya'">Masuk ke rak saya</span> <span class="arr">→</span></button>
        <p class="text-sm"><span class="font-semibold text-teal">Belum punya akun?</span> <a href="{{ route('register') }}" class="link">Daftar</a></p>
    </form>
</x-layouts.guest>
