// Tape player global: satu-satunya pemutar di aplikasi. Hidup di bar bawah (components/player-bar.blade.php),
// jadi tidak ikut diganti saat berpindah halaman. Status (kaset + lagu aktif) disimpan di localStorage.
const KUNCI = 'retrovibe:player';

const baca = () => {
    try {
        const data = JSON.parse(localStorage.getItem(KUNCI) ?? 'null');
        return data && Array.isArray(data.tracks) && data.cassette ? data : null;
    } catch {
        return null;
    }
};

export function createPlayerStore() {
    const awal = baca();

    return {
        cassette: awal?.cassette ?? null, // { id, title, color, url }
        tracks: awal?.tracks ?? [], // [{ id, title, artist, side, duration, source_id }]
        index: Math.min(awal?.index ?? 0, Math.max((awal?.tracks.length ?? 1) - 1, 0)),
        playing: false,
        autostart: false, // true = embed langsung memutar saat dimuat (setelah klik pengguna)
        time: 0,
        duration: 0,
        frame: null,
        error: null, // kode error YouTube (mis. 101/150 = embed dimatikan pemilik video)

        init() {
            window.addEventListener('message', (e) => this.dariYouTube(e));
        },

        get current() {
            return this.tracks[this.index] ?? null;
        },
        get youtubeUrl() {
            return this.current ? `https://www.youtube.com/watch?v=${this.current.source_id}` : null;
        },
        get pesanError() {
            if (!this.error) return null;
            return [101, 150, 153].includes(this.error)
                ? 'Pemilik video mematikan pemutaran di situs lain.'
                : [100].includes(this.error) ? 'Video ini sudah dihapus atau dijadikan privat.' : 'Video ini tidak bisa diputar.';
        },
        get videoUrl() {
            const t = this.current;
            if (!t?.source_id) return null;
            const params = new URLSearchParams({ enablejsapi: '1', autoplay: this.autostart ? '1' : '0', controls: '1', rel: '0', playsinline: '1', origin: location.origin });
            return `https://www.youtube-nocookie.com/embed/${encodeURIComponent(t.source_id)}?${params}`;
        },
        get length() {
            return this.duration || this.current?.duration || 0;
        },
        get progress() {
            return this.length ? Math.min(this.time / this.length, 1) : 0;
        },
        /** Apakah lagu yang sedang aktif milik kaset ini? */
        isActive(cassetteId) {
            return this.cassette?.id === cassetteId;
        },

        // ---------- kontrol ----------
        load(cassette, tracks, index = 0, play = true) {
            if (!tracks.length) return;
            const sama = this.isActive(cassette.id) && this.current?.id === tracks[index]?.id;
            this.cassette = cassette;
            this.tracks = tracks;
            this.index = index;
            if (sama) return this.toggle(play ? true : undefined);
            this.autostart = play;
            this.playing = play;
            this.error = null;
            this.time = 0;
            this.duration = 0;
            this.simpan();
        },
        select(i) {
            if (!this.tracks.length) return;
            this.index = (i + this.tracks.length) % this.tracks.length;
            this.autostart = true;
            this.playing = true;
            this.error = null;
            this.time = 0;
            this.duration = 0;
            this.simpan();
        },
        next() { this.select(this.index + 1); },
        prev() {
            // Lebih dari 3 detik berjalan: ulangi lagu ini dulu, seperti dek kaset sungguhan
            if (this.time > 3) return this.seek(0);
            this.select(this.index - 1);
        },
        toggle(paksa) {
            if (!this.current) return;
            this.playing = paksa ?? !this.playing;
            this.command(this.playing ? 'playVideo' : 'pauseVideo');
        },
        seek(detik) {
            this.time = detik;
            this.command('seekTo', [detik, true]);
        },
        seekFromEvent(e) {
            if (!this.length) return;
            const kotak = e.currentTarget.getBoundingClientRect();
            this.seek(Math.max(0, Math.min(1, (e.clientX - kotak.left) / kotak.width)) * this.length);
        },

        // ---------- komunikasi dengan iframe YouTube ----------
        command(func, args = []) {
            this.frame?.contentWindow?.postMessage(JSON.stringify({ event: 'command', func, args }), '*');
        },
        // Dipanggil saat iframe selesai dimuat: berlangganan event, lalu lanjut putar bila mode play
        sync() {
            this.frame?.contentWindow?.postMessage(JSON.stringify({ event: 'listening', id: 1, channel: 'widget' }), '*');
            if (this.playing) this.command('playVideo');
        },
        dariYouTube(e) {
            if (!this.frame || e.source !== this.frame.contentWindow) return;
            let data;
            try {
                data = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
            } catch {
                return;
            }
            if (data?.event === 'infoDelivery' && data.info) {
                if (typeof data.info.currentTime === 'number') this.time = data.info.currentTime;
                if (typeof data.info.duration === 'number' && data.info.duration > 0) this.duration = data.info.duration;
                if (typeof data.info.playerState === 'number') this.statusPemutar(data.info.playerState);
            } else if (data?.event === 'onError') {
                this.error = Number(data.info) || -1;
                this.playing = false;
            } else if (data?.event === 'onStateChange') {
                this.statusPemutar(data.info);
            }
        },
        // 0 selesai, 1 putar, 2 jeda
        statusPemutar(state) {
            if (state === 0) {
                if (this.tracks.length > 1) this.next();
                else this.playing = false;
            } else if (state === 1) this.playing = true;
            else if (state === 2) this.playing = false;
        },

        // ---------- util ----------
        fmt(detik) {
            const n = Math.max(0, Math.round(detik || 0));
            return `${String(Math.floor(n / 60)).padStart(2, '0')}:${String(n % 60).padStart(2, '0')}`;
        },
        simpan() {
            try {
                localStorage.setItem(KUNCI, JSON.stringify({ cassette: this.cassette, tracks: this.tracks, index: this.index }));
            } catch {
                /* mode privat: pemutar tetap jalan di memori */
            }
        },
    };
}

// Halaman buka kaset: tombol putar, daftar lagu, dan lirik lagu yang sedang aktif
export function cassettePage(cassette, tracks, lyricsUrl) {
    return {
        cassette,
        tracks,
        lyricsUrl,
        lyrics: null,
        lyricsState: 'idle', // idle | loading | ready | missing

        init() {
            this.$watch('$store.player.current', () => this.muatLirik());
            this.muatLirik();
        },

        get player() { return this.$store.player; },
        get aktif() { return this.player.isActive(this.cassette.id); },
        get lagu() { return this.aktif ? this.player.current : null; },
        get sedangPutar() { return this.aktif && this.player.playing; },

        putar(i = 0) {
            this.player.load(this.cassette, this.tracks, i, true);
        },
        // Tombol utama: mulai dari awal kalau kaset ini belum aktif, selain itu jeda/lanjut
        utama() {
            if (this.aktif) this.player.toggle();
            else this.putar(0);
        },
        barisAktif(id) {
            return this.aktif && this.player.current?.id === id;
        },

        async muatLirik() {
            const t = this.lagu;
            this.lyrics = null;
            if (!t) { this.lyricsState = 'idle'; return; }
            this.lyricsState = 'loading';
            try {
                const res = await fetch(`${this.lyricsUrl}?${new URLSearchParams({ artist: t.artist, title: t.title })}`, { headers: { Accept: 'application/json' } });
                const data = res.ok ? await res.json() : {};
                if (this.lagu?.id !== t.id) return; // pengguna sudah pindah lagu
                this.lyrics = data.lyrics ?? null;
                this.lyricsState = this.lyrics ? 'ready' : 'missing';
            } catch {
                if (this.lagu?.id === t.id) this.lyricsState = 'missing';
            }
        },
    };
}
