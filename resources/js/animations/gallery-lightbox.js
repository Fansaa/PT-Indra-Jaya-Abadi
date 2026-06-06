export function initLightbox() {
    const lb = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    if (!lb) return;
    document.querySelectorAll('.gallery-item').forEach((b) => {
        b.addEventListener('click', () => {
            img.src = b.dataset.src;
            lb.classList.remove('hidden');
            lb.classList.add('flex');
        });
    });
    lb.addEventListener('click', () => {
        lb.classList.add('hidden');
        lb.classList.remove('flex');
    });
}
