import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initHero(gsap) {
    // Home page hero — stagger entrance
    if (document.getElementById('hero-title')) {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('#hero-tagline', { opacity: 0, y: 15, duration: 0.55 })
          .from('#hero-title',   { opacity: 0, y: 50, duration: 0.9  }, '-=0.25')
          .from('#hero-desc',    { opacity: 0, y: 22, duration: 0.7  }, '-=0.5')
          .from('#hero-btns',    { opacity: 0, y: 18, duration: 0.55 }, '-=0.45')
          .from('#hero-stats .text-center', { opacity: 0, y: 18, duration: 0.5, stagger: 0.1 }, '-=0.35');

        // Parallax background
        gsap.to('#hero-bg', {
            yPercent: 25,
            ease: 'none',
            scrollTrigger: { trigger: '#hero-bg', start: 'top top', end: 'bottom top', scrub: true },
        });
    }

    // Inner page header — entrance on page load
    if (document.getElementById('ph-title')) {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('#ph-title',      { opacity: 0, y: 35, duration: 0.7 })
          .from('#ph-sub',        { opacity: 0, y: 18, duration: 0.55 }, '-=0.35')
          .from('#ph-breadcrumb', { opacity: 0, y: 12, duration: 0.45 }, '-=0.3');
    }
}
