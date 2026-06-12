import './bootstrap';
import Lenis from 'lenis';
import { initAnimations } from './animations';
import { initContactForm } from './contact';

const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
requestAnimationFrame(raf);

window.lenis = lenis;

// Scroll ke section target saat URL punya #hash (mis. /about#klien-mitra),
// karena Lenis menimpa scroll-to-hash bawaan browser.
function scrollToHash(hash, immediate = false) {
    if (!hash) return;
    const target = document.querySelector(hash);
    if (target) lenis.scrollTo(target, { offset: -90, immediate });
}

document.addEventListener('DOMContentLoaded', () => {
    initAnimations(lenis);
    initContactForm();

    // Pindah dari halaman lain dengan #hash → loncat ke section setelah layout siap.
    if (window.location.hash) {
        requestAnimationFrame(() => scrollToHash(window.location.hash, true));
    }
});

// Klik anchor #hash di halaman yang sama → smooth scroll via Lenis.
document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href*="#"]');
    if (!link) return;
    const url = new URL(link.href, window.location.href);
    if (url.pathname === window.location.pathname && url.hash) {
        e.preventDefault();
        history.pushState(null, '', url.hash);
        scrollToHash(url.hash);
    }
});
