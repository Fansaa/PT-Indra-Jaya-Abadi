import './bootstrap';
import Lenis from 'lenis';
import { initAnimations } from './animations';
import { initContactForm } from './contact';

const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
requestAnimationFrame(raf);

window.lenis = lenis;
document.addEventListener('DOMContentLoaded', () => {
    initAnimations(lenis);
    initContactForm();
});
