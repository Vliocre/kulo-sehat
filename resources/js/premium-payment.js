const checkoutForm = document.querySelector('[data-snap-checkout]');

checkoutForm?.addEventListener('submit', async (event) => {
    const snap = window.snap;

    if (typeof snap?.pay !== 'function') {
        return;
    }

    event.preventDefault();

    const button = checkoutForm.querySelector('button[type="submit"]');
    const errorNotice = document.getElementById('snap-checkout-error');
    const statusForm = document.getElementById('check-payment-status');

    if (button.disabled) {
        return;
    }

    button.disabled = true;
    errorNotice.hidden = true;

    const showError = (message) => {
        errorNotice.textContent = message;
        errorNotice.hidden = false;
        button.disabled = false;
    };

    try {
        const response = await fetch(checkoutForm.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(checkoutForm),
        });
        const checkout = await response.json();

        if (response.status === 409 && checkout.status_url) {
            button.disabled = false;
            window.location.assign(checkout.status_url);
            return;
        }

        if (!response.ok) {
            showError(checkout.message || 'Checkout Midtrans belum bisa dibuka. Silakan coba lagi.');
            return;
        }

        if (!checkout.snap_token) {
            button.disabled = false;
            window.location.assign(checkout.redirect_url);
            return;
        }

        const checkStatus = () => statusForm.requestSubmit();

        snap.pay(checkout.snap_token, {
            onSuccess: checkStatus,
            onPending: checkStatus,
            onError: () => showError('Pembayaran belum berhasil. Buka kembali checkout untuk mencoba lagi.'),
            onClose: () => { button.disabled = false; },
        });
    } catch {
        showError('Checkout Midtrans belum bisa dibuka. Silakan coba lagi.');
    }
});
