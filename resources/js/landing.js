// Animasi landing page: scroll-reveal dan tombol "Ulangi opening".
let observer;

export function observeReveals(root = document) {
    const items = root.querySelectorAll('.reveal:not(.is-in)');
    if (!('IntersectionObserver' in window)) return items.forEach((el) => el.classList.add('is-in'));
    observer ??= new IntersectionObserver(
        (entries) => entries.forEach((e) => {
            if (e.isIntersecting) { e.target.classList.add('is-in'); observer.unobserve(e.target); }
        }),
        { threshold: 0.2, rootMargin: '0px 0px -40px 0px' },
    );
    items.forEach((el) => observer.observe(el));
}

export function landing() {
    return {
        intro: true,
        ulangi() {
            this.intro = false;
            void this.$root.offsetWidth; // reflow supaya animasi mulai dari awal
            this.intro = true;
        },
    };
}
