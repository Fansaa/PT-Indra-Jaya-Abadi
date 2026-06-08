import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initReveal(gsap) {
    ScrollTrigger.batch('.reveal', {
        onEnter: batch => gsap.to(batch, {
            opacity: 1, y: 0, duration: 0.7, ease: 'power2.out', stagger: 0.1, overwrite: true,
        }),
        start: 'top 88%',
        once: true,
    });

    ScrollTrigger.batch('.reveal-left', {
        onEnter: batch => gsap.to(batch, {
            opacity: 1, x: 0, duration: 0.85, ease: 'power2.out', stagger: 0.12, overwrite: true,
        }),
        start: 'top 88%',
        once: true,
    });

    ScrollTrigger.batch('.reveal-right', {
        onEnter: batch => gsap.to(batch, {
            opacity: 1, x: 0, duration: 0.85, ease: 'power2.out', stagger: 0.12, overwrite: true,
        }),
        start: 'top 88%',
        once: true,
    });

    ScrollTrigger.batch('.reveal-scale', {
        onEnter: batch => gsap.to(batch, {
            opacity: 1, scale: 1, duration: 0.65, ease: 'back.out(1.4)', stagger: 0.09, overwrite: true,
        }),
        start: 'top 88%',
        once: true,
    });
}
