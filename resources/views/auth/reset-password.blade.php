<x-layouts.guest title="Atur ulang kata sandi" eyebrow="SIDE A / FRESH START" heading="Kata sandi baru." sub="Pilih yang kuat, minimal 8 karakter." color="purple" label="A new side of you">
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" :value="$email" required autofocus autocomplete="username" />
        <x-field name="password" label="Kata sandi baru" type="password" :toggle="true" required autocomplete="new-password" />
        <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" :toggle="true" required autocomplete="new-password" />
        <button class="btn w-full">Simpan kata sandi <span class="arr">→</span></button>
    </form>
</x-layouts.guest>
