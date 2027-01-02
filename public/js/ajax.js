document.addEventListener('submit', async function (event) {
    const form = event.target.closest('form[data-ajax]');
    if (!form) {
        return;
    }

    event.preventDefault();

    if (form.matches('.cart-form') && form.dataset.inCart === '1') {
        window.location.assign(form.dataset.cartUrl);
        return;
    }

    const submitter = form.querySelector('[type="submit"]');
    if (submitter) {
        submitter.disabled = true;
    }

    const requestUrl = form.getAttribute('action');

    try {
        const response = await fetch(requestUrl, {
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

        if (data.csrf_token && data.csrf_hash) {
            document.querySelectorAll('input[type="hidden"]').forEach(function (input) {
                if (input.name === data.csrf_token) {
                    input.value = data.csrf_hash;
                }
            });
        }

        if (data.message) {
              showToast(data.message, 'success');
        }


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

        if (form.matches('.wishlist-form')) {
            const nextState = typeof data.isWishlisted === 'boolean'
                ? data.isWishlisted
                : requestUrl !== form.dataset.removeUrl;
            setWishlistState(form, nextState);
        }

        if (form.matches('.cart-form') && data.productId) {
            setCartState(form, true);
        }

        if (data.removedFromWishlist) {
            const productId = form.querySelector('input[name="id"]')?.value;
            const productWishlistForm = Array.from(document.querySelectorAll('.wishlist-form')).find(function (candidate) {
                return candidate.querySelector('input[name="id"]')?.value === productId;
            });
            if (productWishlistForm) {
                setWishlistState(productWishlistForm, false);
            }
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

function setWishlistState(form, isAdded) {
    const button = form.querySelector('.wishlist-btn');
    const label = form.querySelector('.wishlist-label');

    form.dataset.wishlisted = isAdded ? '1' : '0';
    form.setAttribute('action', isAdded ? form.dataset.removeUrl : form.dataset.addUrl);

    if (button) {
        button.classList.toggle('is-added', isAdded);
    }
    if (label) {
        label.textContent = isAdded ? 'Added in Wishlist' : 'Add to Wishlist';
    }
}

function setCartState(form, isAdded) {
    const button = form.querySelector('[type="submit"]');

    form.dataset.inCart = isAdded ? '1' : '0';
    if (button) {
        button.textContent = isAdded ? 'Added in Cart' : 'Add to Cart';
    }
}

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


    window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
    });
}
