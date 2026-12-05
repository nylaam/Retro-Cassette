<x-layouts.guest title="Lupa kata sandi" eyebrow="SIDE B / NO WORRIES" heading="Lupa kata sandi?" sub="Tulis emailmu, kami kirim tautan untuk membuat yang baru." color="teal" label="Let's find your way back">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus />
        <button class="btn w-full">Kirim tautan reset <span class="arr">→</span></button>
        <p class="text-sm"><a href="{{ route('login') }}" class="link">← Kembali masuk</a></p>
    </form>
</x-layouts.guest>
