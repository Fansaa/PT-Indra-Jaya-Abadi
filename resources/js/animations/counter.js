import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initCounters(gsap) {
    gsap.utils.toArray('.counter').forEach((el) => {
        const target = parseInt(el.dataset.target || '0', 10);
        const obj = { v: 0 };
        ScrollTrigger.create({
            trigger: el, start: 'top 90%', once: true,
            onEnter: () => gsap.to(obj, {
                v: target, duration: 1.5, ease: 'power1.out',
                onUpdate: () => { el.textContent = Math.round(obj.v) + '+'; },
            }),
        });
    });
}
