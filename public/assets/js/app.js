(() => {
    const buttons = document.querySelectorAll('.js-trip-details');
    if (!buttons.length) return;

    const modalEl = document.getElementById('tripDetailsModal');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    const setText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text ?? '';
    };

    buttons.forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-trip-id');
            try {
                const res = await fetch(`${document.body.dataset.basePath}/trips/${id}/details`);
                const data = await res.json();
                if (data.error) throw new Error(data.error);

                setText('m-author', data.author);
                setText('m-phone', data.phone);
                setText('m-email', data.email);
                setText('m-total', data.total_seats);

                modal?.show();
            } catch (e) {
                alert("Impossible de charger les détails.");
            }
        });
    });
})();