// Navigasi tanpa muat ulang penuh (pjax ringan): hanya #page yang diganti, jadi tape player di bar bawah
// tidak terputus. Jika apa pun gagal, jatuh kembali ke navigasi biasa.
const AREA = '#page';

const bisaDiambil = (a, e) => {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return false;
    if (a.target && a.target !== '_self') return false;
    if (a.hasAttribute('download') || a.hasAttribute('data-no-nav')) return false;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin) return false;
    if (url.pathname === location.pathname && url.search === location.search && url.hash) return false; // anchor di halaman yang sama
    return true;
};

async function ganti(url, { push }) {
    let res;
    try {
        res = await fetch(url, { headers: { 'X-Requested-With': 'fetch', Accept: 'text/html' }, credentials: 'same-origin' });
        const tipe = res.headers.get('content-type') ?? '';
        if (!tipe.includes('text/html')) throw new Error('bukan html');
        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        const baru = doc.querySelector(AREA);
        const lama = document.querySelector(AREA);
        // Halaman tanpa #page (mis. login setelah sesi habis) butuh muat ulang penuh
        if (!baru || !lama) throw new Error('tanpa area');

        document.title = doc.title;
        lama.replaceWith(baru);
        if (push) history.pushState({}, '', res.url);
        const { hash } = new URL(res.url);
        if (hash) document.querySelector(hash)?.scrollIntoView();
        else window.scrollTo(0, 0);
        document.dispatchEvent(new CustomEvent('page:loaded'));
    } catch {
        location.href = url;
    }
}

export function initNavigation() {
    document.addEventListener('click', (e) => {
        const a = e.target.closest?.('a[href]');
        if (!a || !document.querySelector(AREA)?.contains(a) || !bisaDiambil(a, e)) return;
        e.preventDefault();
        ganti(a.href, { push: true });
    });
    window.addEventListener('popstate', () => ganti(location.href, { push: false }));
}
