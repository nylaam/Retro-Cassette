// Preferensi pemutar (halaman Profil): suara klik tombol dan pengurangan animasi. Disimpan di browser.
const KLIK = 'retrovibe:click';
const GERAK = 'retrovibe:motion';

const baca = (kunci, awal) => {
    try { return localStorage.getItem(kunci) ?? awal; } catch { return awal; }
};
const tulis = (kunci, nilai) => {
    try { localStorage.setItem(kunci, nilai); } catch { /* abaikan */ }
};

let audio;
function bunyiKlik() {
    try {
        audio ??= new (window.AudioContext || window.webkitAudioContext)();
        const osc = audio.createOscillator();
        const gain = audio.createGain();
        osc.type = 'square';
        osc.frequency.value = 220;
        gain.gain.setValueAtTime(0.04, audio.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, audio.currentTime + 0.05);
        osc.connect(gain).connect(audio.destination);
        osc.start();
        osc.stop(audio.currentTime + 0.05);
    } catch { /* browser tanpa WebAudio */ }
}

// Pasang sekali: bunyi "klik" kaset tiap tombol/tautan .btn ditekan, jika diaktifkan
export function initPrefs() {
    document.addEventListener('click', (e) => {
        if (baca(KLIK, 'off') === 'on' && e.target.closest?.('button, .btn, .btn-secondary')) bunyiKlik();
    });
}

export function prefs() {
    return {
        klik: baca(KLIK, 'off'), // off | on
        gerak: baca(GERAK, 'system'), // system | reduce | full

        get labelKlik() { return this.klik === 'on' ? 'Aktif' : 'Nonaktif'; },
        get labelGerak() { return { system: 'Ikuti sistem', reduce: 'Kurangi', full: 'Penuh' }[this.gerak]; },

        ubahKlik() {
            this.klik = this.klik === 'on' ? 'off' : 'on';
            tulis(KLIK, this.klik);
            if (this.klik === 'on') bunyiKlik();
        },
        ubahGerak() {
            this.gerak = { system: 'reduce', reduce: 'full', full: 'system' }[this.gerak];
            tulis(GERAK, this.gerak);
            if (this.gerak === 'system') delete document.documentElement.dataset.motion;
            else document.documentElement.dataset.motion = this.gerak;
        },
    };
}
