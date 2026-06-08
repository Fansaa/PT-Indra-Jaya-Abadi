export function initNavbar() {
    const nav = document.getElementById('site-nav');
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('mobile-menu');
    const apply = () => {
        if (window.scrollY > 40) nav.classList.add('bg-[rgba(15,30,53,0.85)]', 'backdrop-blur-md', 'border-b', 'border-white/10');
        else nav.classList.remove('bg-[rgba(15,30,53,0.85)]', 'backdrop-blur-md', 'border-b', 'border-white/10');
    };
    apply();
    window.addEventListener('scroll', apply);
    toggle?.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden');
        toggle.textContent = open ? '☰' : '✕';
    });
}
