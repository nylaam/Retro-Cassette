// Wizard buat/ubah kaset (satu <form>, empat langkah):
// 01 Detail kaset · 02 Tambah lagu · 03 Urutan & sisi · 04 Simpan.
// Lagu ditambahkan dengan menempel link/ID YouTube lalu mengisi judul dan artis. Urutan diatur dengan tombol naik/turun.
const MAKS_LAGU = 30;
const LANGKAH = [
    { n: 1, nama: 'Detail kaset' },
    { n: 2, nama: 'Tambah lagu' },
    { n: 3, nama: 'Urutan & sisi' },
    { n: 4, nama: 'Simpan' },
];
let uid = 0;

const lagu = (t = {}) => ({
    uid: ++uid,
    title: t.title ?? '',
    artist: t.artist ?? '',
    duration_sec: Number(t.duration_sec) || 0,
    source_id: t.source_id ?? '',
    side: t.side === 'B' ? 'B' : 'A',
});

/** ID video dari URL (watch?v=, youtu.be/, embed/, shorts/, live/) atau ID polos 11 karakter. */
export function ambilIdYouTube(input) {
    const teks = (input ?? '').trim();
    if (/^[A-Za-z0-9_-]{11}$/.test(teks)) return teks;
    const m = teks.match(/(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/|v\/))([A-Za-z0-9_-]{11})/);
    return m ? m[1] : null;
}

/** "3:45" atau "1:02:03" atau "225" menjadi detik. Kosong = 0, tidak valid = null. */
export function bacaDurasi(input) {
    const teks = (input ?? '').trim();
    if (!teks) return 0;
    if (!/^\d+(:\d{1,2}){0,2}$/.test(teks)) return null;
    return teks.split(':').reduce((total, bagian) => total * 60 + Number(bagian), 0);
}

export function cassetteForm({ awal, colors, editing, errorStep, labels }) {
    return {
        colors,
        labels,
        editing,
        langkah: LANGKAH,
        step: errorStep ?? 1,
        title: awal.title,
        color: awal.color,
        note: awal.note,
        visibility: awal.visibility,
        tracks: [],

        // draf lagu di langkah 2
        draf: { url: '', title: '', artist: '', durasi: '', side: 'A' },
        pesanDraf: '',
        sedangKirim: false,

        init() {
            this.tracks = (awal.tracks ?? []).map(lagu);
            this.urutkanSisi();
        },

        // ---------- turunan ----------
        get shell() {
            return this.colors.find((c) => c.key === this.color)?.hex ?? '#28645d';
        },
        get shortTitle() {
            const t = this.title.trim() || 'Judul kasetmu';
            return t.length > 28 ? t.slice(0, 27) + '…' : t;
        },
        get penuh() {
            return this.tracks.length >= MAKS_LAGU;
        },
        get namaWarna() {
            return this.colors.find((c) => c.key === this.color)?.name ?? '';
        },
        get totalDetik() {
            return this.tracks.reduce((s, t) => s + (t.duration_sec || 0), 0);
        },
        get judulHalaman() {
            if (this.editing) return this.step === 1 ? 'Kasetmu, versi baru.' : ['', '', 'Tambah lagu', 'Urutan & sisi', 'Simpan perubahan'][this.step];
            return ['', 'Mulai dari sebuah rasa.', 'Isi dengan lagu favoritmu.', 'Atur urutan & sisinya.', 'Siap masuk rak?'][this.step];
        },
        get subjudul() {
            if (this.editing && this.step === 1) return 'Ubah detail, dekorasi, atau susunan lagumu.';
            return ['', 'Kasih nama, pilih warna, lalu isi dengan lagu favoritmu.', 'Tempel link YouTube, isi judul dan artisnya.', 'Pindahkan lagu naik/turun atau ke sisi lain.', 'Cek sekali lagi. Mixtape ini sepenuhnya kamu.'][this.step];
        },
        get kembali() {
            if (this.step === 1) return { teks: this.editing ? 'Kembali ke rak' : 'Kembali ke rak', aksi: null };
            return { teks: this.langkah[this.step - 2].nama, aksi: () => this.ke(this.step - 1) };
        },
        get stepperTampil() {
            return !this.editing || this.step > 1;
        },
        get judulValid() {
            return this.title.trim().length > 0;
        },
        daftarSisi(side) {
            return this.tracks.filter((t) => t.side === side);
        },
        detikSisi(side) {
            return this.daftarSisi(side).reduce((s, t) => s + (t.duration_sec || 0), 0);
        },
        // Posisi lagu dalam urutan global (tracks sudah terurut sisi A lalu B)
        indeks(track) {
            return this.tracks.indexOf(track);
        },

        // ---------- navigasi langkah ----------
        ke(n) {
            if (n > 1 && !this.judulValid) {
                this.step = 1;
                this.$nextTick(() => this.$refs.judul?.focus());
                return;
            }
            this.step = n;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        lanjut() {
            this.ke(Math.min(this.step + 1, 4));
        },
        bolehKe(n) {
            return n <= this.step || this.judulValid;
        },

        // ---------- lagu ----------
        urutkanSisi() {
            this.tracks = [...this.tracks].sort((a, b) => a.side.localeCompare(b.side)); // sort stabil: urutan dalam sisi terjaga
        },
        tambahLagu() {
            this.pesanDraf = '';
            const id = ambilIdYouTube(this.draf.url);
            const detik = bacaDurasi(this.draf.durasi);
            if (this.penuh) return (this.pesanDraf = `Maksimal ${MAKS_LAGU} lagu per kaset.`);
            if (!id) return (this.pesanDraf = 'Link atau ID video YouTube tidak dikenali.');
            if (this.tracks.some((t) => t.source_id === id)) return (this.pesanDraf = 'Lagu itu sudah ada di kaset ini.');
            if (!this.draf.title.trim()) return (this.pesanDraf = 'Judul lagu wajib diisi.');
            if (!this.draf.artist.trim()) return (this.pesanDraf = 'Nama artis wajib diisi.');
            if (detik === null) return (this.pesanDraf = 'Durasi ditulis seperti 3:45.');

            this.tracks.push(lagu({ source_id: id, title: this.draf.title.trim(), artist: this.draf.artist.trim(), duration_sec: detik, side: this.draf.side }));
            this.urutkanSisi();
            this.draf = { url: '', title: '', artist: '', durasi: '', side: this.draf.side };
            this.$nextTick(() => this.$refs.url?.focus());
        },
        hapus(track) {
            this.tracks.splice(this.indeks(track), 1);
        },
        // Pindah naik/turun hanya di dalam sisi yang sama
        geser(track, arah) {
            const i = this.indeks(track);
            const j = i + arah;
            if (!this.bisaGeser(track, arah)) return;
            [this.tracks[i], this.tracks[j]] = [this.tracks[j], this.tracks[i]];
        },
        bisaGeser(track, arah) {
            const j = this.indeks(track) + arah;
            return j >= 0 && j < this.tracks.length && this.tracks[j].side === track.side;
        },
        // Ganti sisi: lagu menjadi yang terakhir di sisi tujuan
        ubahSisi(track) {
            track.side = track.side === 'A' ? 'B' : 'A';
            this.tracks.splice(this.indeks(track), 1);
            this.tracks.push(track);
            this.urutkanSisi();
        },

        durasi(detik) {
            const n = Math.max(0, Math.round(detik || 0));
            return `${Math.floor(n / 60)}:${String(n % 60).padStart(2, '0')}`;
        },
        kirim() {
            this.sedangKirim = true;
        },
    };
}
