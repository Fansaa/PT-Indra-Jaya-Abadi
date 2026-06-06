export function initHero(gsap) {
    const title = document.getElementById('hero-title');
    if (!title) return;
    gsap.from(title, { opacity: 0, y: 40, duration: 1, ease: 'power3.out' });
}
