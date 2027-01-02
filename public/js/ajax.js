document.addEventListener('submit', async function (event) {
    const form = event.target.closest('form[data-ajax]');
    if (!form) {
        return;
    }

    event.preventDefault();

    const submitter = form.querySelector('[type="submit"]');
    if (submitter) {
        submitter.disabled = true;
    }

    try {
        const response = await fetch(form.getAttribute('action'), {
            method: form.method || 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'The request could not be completed.');
        }

        showToast(data.message || 'Success', 'success');

        if (typeof data.cartCount !== 'undefined') {
            document.querySelectorAll('[data-cart-count]').forEach(function (badge) {
                badge.textContent = data.cartCount;
                badge.style.display = data.cartCount > 0 ? '' : 'none';
            });
        }

        if (typeof data.wishlistCount !== 'undefined') {
            document.querySelectorAll('[data-wishlist-count]').forEach(function (badge) {
                badge.textContent = data.wishlistCount;
                badge.style.display = data.wishlistCount > 0 ? '' : 'none';
            });
        }

        if (data.redirect) {
            window.location.assign(data.redirect);
        } else if (form.dataset.ajaxReload === 'true') {
            window.location.reload();
        }
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        if (submitter) {
            submitter.disabled = false;
        }
    }
});

function showToast(message, type) {
    let toast = document.getElementById('ajax-toast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'ajax-toast';
        toast.style.position = 'fixed';
        toast.style.right = '20px';
        toast.style.bottom = '20px';
        toast.style.zIndex = '9999';
        toast.style.maxWidth = '360px';
        toast.style.padding = '12px 16px';
        toast.style.borderRadius = '6px';
        toast.style.color = '#fff';
        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,.2)';
        toast.style.fontFamily = 'Segoe UI, Tahoma, sans-serif';
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.style.background = type === 'success' ? '#198754' : '#dc3545';

    window.clearTimeout(toast.hideTimer);
    toast.hideTimer = window.setTimeout(function () {
        toast.remove();
    }, 3500);
}
