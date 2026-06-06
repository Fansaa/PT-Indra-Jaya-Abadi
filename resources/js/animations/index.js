import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initNavbar } from './navbar';
import { initReveal } from './reveal';
import { initCounters } from './counter';
import { initHero } from './hero';
import { initLightbox } from './gallery-lightbox';
import { initProjectsFilter } from './projects-filter';

gsap.registerPlugin(ScrollTrigger);

export function initAnimations(lenis) {
    if (lenis) lenis.on('scroll', ScrollTrigger.update);
    initNavbar();
    initReveal(gsap);
    initCounters(gsap);
    initHero(gsap);
    initLightbox();
    initProjectsFilter();
}
