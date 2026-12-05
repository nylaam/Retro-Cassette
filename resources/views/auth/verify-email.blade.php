<x-layouts.guest title="Verifikasi email" eyebrow="SIDE A / ALMOST THERE" heading="Cek emailmu." sub="Kami sudah mengirim tautan verifikasi. Klik tautan itu sebelum mulai. Belum masuk? Kami kirim lagi." color="purple" label="Check your inbox">
    @if (session('status') === 'verification-link-sent')
        <p class="banner mb-6 font-medium" role="status">Tautan verifikasi baru sudah dikirim ke emailmu.</p>
    @endif
    <div class="flex flex-wrap items-center gap-4">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn">Kirim ulang email <span class="arr">→</span></button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="link">Keluar</button></form>
    </div>
</x-layouts.guest>
