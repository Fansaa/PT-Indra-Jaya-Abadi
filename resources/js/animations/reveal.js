import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initReveal(gsap) {
    gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.to(el, {
            opacity: 1, y: 0, duration: 0.7, ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 85%' },
        });
    });
}
