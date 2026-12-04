// Form buat/edit kaset, preview live, pencarian lagu, waiting list, dan pengaturan urutan + sisi A/B (maks 30 lagu).
const MAKS_LAGU = 30;
const KUNCI_WAITLIST = 'retro-cassette:waitlist';
let uid = 0;

const lagu = (t = {}) => ({
    uid: ++uid,
    title: t.title ?? '',
    artist: t.artist ?? '',
    duration_sec: t.duration_sec ?? 0,
    source_id: t.source_id ?? '',
    side: t.side ?? 'A',
});

// localStorage bisa melempar error (mode privat, dll), jadi diwrap sama try/catch
const baca = () => {
    try {
        const data = JSON.parse(localStorage.getItem(KUNCI_WAITLIST) ?? '[]');
        return Array.isArray(data) ? data : [];
    } catch {
        return [];
    }
};
const simpan = (data) => {
    try {
        localStorage.setItem(KUNCI_WAITLIST, JSON.stringify(data));
    } catch {
        /* abaikan: waiting list tetap jalan di memori */
    }
};

export function cassetteForm(awal, colors, searchUrl) {
    return {
        colors,
        searchUrl,
        title: awal.title,
        color: awal.color,
        note: awal.note,
        tracks: [],

        query: '',
        results: [],
        searching: false,
        searchMessage: '',
        notice: '',
        waitlist: baca(),

        init() {
            this.tracks = (awal.tracks ?? []).map(lagu);
            this.urutkanSisi();
        },

        get shell() {
            return this.colors.find((c) => c.key === this.color)?.hex ?? '#28645d';
        },
        get shortTitle() {
            const t = this.title || 'Your mixtape title';
            return t.length > 22 ? t.slice(0, 21) + '…' : t;
        },
        get penuh() {
            return this.tracks.length >= MAKS_LAGU;
        },

        // ---------- daftar lagu ----------
        urutkanSisi() {
            this.tracks = [...this.tracks].sort((a, b) => a.side.localeCompare(b.side));
        },
        adaDiKaset(sourceId) {
            return this.tracks.some((t) => t.source_id === sourceId);
        },
        tambah(item, side = 'A') {
            if (this.penuh) return this.beritahu(`Maksimal ${MAKS_LAGU} lagu per kaset.`);
            if (item.source_id && this.adaDiKaset(item.source_id)) return this.beritahu('Lagu itu sudah ada di kaset ini.');
            this.tracks.push(lagu({ ...item, side }));
            this.urutkanSisi();
            this.beritahu(`"${item.title || 'Lagu'}" ditambahkan ke Side ${side}.`);
        },
        tambahKosong() {
            if (this.penuh) return this.beritahu(`Maksimal ${MAKS_LAGU} lagu per kaset.`);
            this.tracks.push(lagu());
            this.urutkanSisi();
        },
        hapus(i) {
            this.tracks.splice(i, 1);
        },
        // Pindah naik/turun hanya di dalam sisi yang sama
        geser(i, arah) {
            const j = i + arah;
            if (j < 0 || j >= this.tracks.length || this.tracks[j].side !== this.tracks[i].side) return;
            [this.tracks[i], this.tracks[j]] = [this.tracks[j], this.tracks[i]];
        },
        bisaGeser(i, arah) {
            const j = i + arah;
            return j >= 0 && j < this.tracks.length && this.tracks[j].side === this.tracks[i].side;
        },
        // Ganti sisi: lagu menjadi yang terakhir di sisi tujuan
        ubahSisi(i, side) {
            const [t] = this.tracks.splice(i, 1);
            t.side = side;
            this.tracks.push(t);
            this.urutkanSisi();
        },
        awalSisi(i) {
            return i === 0 || this.tracks[i - 1].side !== this.tracks[i].side;
        },
        jumlahSisi(side) {
            return this.tracks.filter((t) => t.side === side).length;
        },
        beritahu(pesan) {
            this.notice = pesan;
            clearTimeout(this._timer);
            this._timer = setTimeout(() => (this.notice = ''), 3500);
        },

        // ---------- pencarian ----------
        async cari() {
            const q = this.query.trim();
            if (q.length < 2) return;
            this.searching = true;
            this.searchMessage = '';
            this.results = [];
            try {
                const res = await fetch(`${this.searchUrl}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' } });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    this.searchMessage = data.message ?? 'Pencarian gagal. Coba lagi.';
                } else {
                    this.results = data.results ?? [];
                    if (!this.results.length) this.searchMessage = 'Tidak ada hasil. Coba kata kunci lain.';
                }
            } catch {
                this.searchMessage = 'Tidak bisa terhubung ke server.';
            } finally {
                this.searching = false;
            }
        },

        // ---------- waiting list (disimpan di browser, tetap ada walau halaman ditutup) ----------
        keWaitlist(item) {
            if (this.waitlist.some((w) => w.source_id === item.source_id)) return this.beritahu('Lagu itu sudah ada di waiting list.');
            this.waitlist.push({
                source_id: item.source_id,
                title: item.title,
                artist: item.artist,
                duration_sec: item.duration_sec ?? 0,
            });
            simpan(this.waitlist);
            this.beritahu(`"${item.title}" masuk waiting list.`);
        },
        hapusWaitlist(i) {
            this.waitlist.splice(i, 1);
            simpan(this.waitlist);
        },
        dariWaitlist(i, side) {
            const item = this.waitlist[i];
            if (this.penuh || this.adaDiKaset(item.source_id)) return this.tambah(item, side); // tambah() menjelaskan alasannya
            this.tambah(item, side);
            this.hapusWaitlist(i);
        },
        kosongkanWaitlist() {
            this.waitlist = [];
            simpan(this.waitlist);
        },

        durasi(detik) {
            const n = Math.max(0, Math.round(detik || 0));
            return `${Math.floor(n / 60)}:${String(n % 60).padStart(2, '0')}`;
        },
    };
}
