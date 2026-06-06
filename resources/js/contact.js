export function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;
    const status = document.getElementById('contact-status');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(form));
        const res = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                'Accept': 'application/json',
            },
            body: JSON.stringify(data),
        });
        status.classList.remove('hidden');
        if (res.ok) { status.textContent = form.dataset.success || 'OK'; form.reset(); status.className = 'text-sm text-green-600'; }
        else { status.textContent = 'Error'; status.className = 'text-sm text-red-600'; }
    });
}
