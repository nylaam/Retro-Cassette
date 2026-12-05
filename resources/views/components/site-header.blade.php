{{-- Header halaman publik: landing, masuk, daftar --}}
<header class="border-b border-ink">
    <div class="mx-auto flex max-w-page items-center justify-between gap-3 px-5 py-4 lg:px-16">
        <x-brand />
        <nav class="flex items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('shelf.index') }}" class="btn !h-12 !px-5">Rak saya <span class="arr">→</span></a>
            @else
                <a href="{{ route('login') }}" class="btn-secondary !px-5 sm:!px-7">Masuk</a>
                <a href="{{ route('register') }}" class="btn !px-4 sm:!px-6">Mulai bikin <span class="arr">→</span></a>
            @endauth
        </nav>
    </div>
</header>
