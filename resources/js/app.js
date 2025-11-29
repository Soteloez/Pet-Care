document.addEventListener('DOMContentLoaded', () => {
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

    document.querySelectorAll('.favorite-toggle').forEach(btn => {
        btn.addEventListener('click', async () => {
            const productId = btn.dataset.productId;
            const icon = btn.querySelector('.favorite-icon');

            if (!productId || !csrfToken) return;

            try {
                const res = await fetch('/favoritos/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ product_id: productId }),
                });

                if (!res.ok) return;

                const data = await res.json();

                // Cambiar color del corazón
                if (data.favorited) {
                    icon.classList.remove('text-slate-400');
                    icon.classList.add('text-pink-500');
                } else {
                    icon.classList.remove('text-pink-500');
                    icon.classList.add('text-slate-400');
                }
            } catch (e) {
                console.error(e);
            }
        });
    });
});
