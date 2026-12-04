// Tape player halaman buka kaset. `tracks` datang dari server (lihat cassettes/show.blade.php).
export function tapePlayer(tracks, lyricsUrl) {
    return {
        tracks,
        lyricsUrl,
        index: 0,
        playing: false,
        lyrics: null, // null = belum ada, string = teks lirik
        lyricsState: 'idle', // idle | loading | ready | missing

        init() {
            this.$watch('index', () => this.muatLirik());
            this._onMessage = (e) => this.dariYouTube(e);
            window.addEventListener('message', this._onMessage);
            this.muatLirik();
        },

        destroy() {
            window.removeEventListener('message', this._onMessage);
        },

        get current() {
            return this.tracks[this.index] ?? null;
        },

        get videoUrl() {
            const t = this.current;
            if (!t || t.source_type !== 'youtube' || !t.source_id) return null;
            return `https://www.youtube-nocookie.com/embed/${encodeURIComponent(t.source_id)}?enablejsapi=1&autoplay=0&controls=1&rel=0`;
        },

        command(func) {
            this.$refs.frame?.contentWindow?.postMessage(JSON.stringify({ event: 'command', func, args: [] }), '*');
        },

        // Dipanggil saat iframe selesai dimuat: berlangganan event player, lalu lanjut putar kalau mode play.
        sync() {
            this.$refs.frame?.contentWindow?.postMessage(JSON.stringify({ event: 'listening', id: 1, channel: 'widget' }), '*');
            if (this.playing) this.command('playVideo');
        },

        // Event dari YouTube: 0 = selesai (lanjut lagu berikutnya), 1 = play, 2 = pause
        dariYouTube(e) {
            if (e.source !== this.$refs.frame?.contentWindow) return;
            let data;
            try {
                data = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
            } catch {
                return;
            }
            if (data?.event !== 'onStateChange') return;
            if (data.info === 0 && this.tracks.length > 1) this.select(this.index + 1);
            else if (data.info === 0) this.playing = false;
            else if (data.info === 1) this.playing = true;
            else if (data.info === 2) this.playing = false;
        },

        select(i) {
            if (!this.tracks.length) return;
            this.index = (i + this.tracks.length) % this.tracks.length;
            this.playing = true;
        },

        toggle() {
            this.playing = !this.playing;
            this.$nextTick(() => this.command(this.playing ? 'playVideo' : 'pauseVideo'));
        },

        async muatLirik() {
            const t = this.current;
            this.lyrics = null;
            if (!t) {
                this.lyricsState = 'idle';
                return;
            }
            this.lyricsState = 'loading';
            const untuk = t.id;
            try {
                const res = await fetch(`${this.lyricsUrl}?${new URLSearchParams({ artist: t.artist, title: t.title })}`, {
                    headers: { Accept: 'application/json' },
                });
                const data = res.ok ? await res.json() : {};
                if (this.current?.id !== untuk) return; // pengguna sudah pindah lagu
                this.lyrics = data.lyrics ?? null;
                this.lyricsState = this.lyrics ? 'ready' : 'missing';
            } catch {
                if (this.current?.id === untuk) this.lyricsState = 'missing';
            }
        },
    };
}
