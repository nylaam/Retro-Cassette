<x-layouts.guest title="Konfirmasi kata sandi" eyebrow="SIDE B / SECURE AREA" heading="Satu langkah lagi." sub="Ini area aman. Konfirmasi kata sandimu sebelum lanjut." color="teal" label="Just making sure it's you">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <x-field name="password" label="Kata sandi" type="password" :toggle="true" required autofocus autocomplete="current-password" />
        <button class="btn w-full">Konfirmasi <span class="arr">→</span></button>
    </form>
</x-layouts.guest>
