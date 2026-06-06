export function initProjectsFilter() {
    const btns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.project-item');
    if (!btns.length) return;
    btns.forEach((btn) => btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        btns.forEach((b) => b.classList.remove('bg-primary', 'text-black'));
        btn.classList.add('bg-primary', 'text-black');
        items.forEach((it) => {
            it.style.display = (f === 'all' || it.dataset.category === f) ? '' : 'none';
        });
    }));
}
