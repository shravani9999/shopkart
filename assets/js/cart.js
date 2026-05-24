// AJAX helpers for cart actions. Plain fetch, no framework.

function refreshBadge(count) {
    const badge = document.getElementById('cart-count');
    if (badge) badge.textContent = count;
}

async function postForm(url, data) {
    const body = new URLSearchParams(data);
    const res  = await fetch(url, { method: 'POST', body });
    if (!res.ok) throw new Error('Request failed: ' + res.status);
    return res.json();
}

document.addEventListener('click', async (e) => {
    const addBtn = e.target.closest('[data-add-to-cart]');
    if (addBtn) {
        e.preventDefault();
        const productId = addBtn.dataset.addToCart;
        const qty       = addBtn.dataset.quantity || 1;
        try {
            const res = await postForm(addBtn.dataset.endpoint, {
                product_id: productId,
                quantity:   qty,
            });
            refreshBadge(res.cart_count);
            addBtn.textContent = 'Added ✓';
            addBtn.classList.remove('btn-primary');
            addBtn.classList.add('btn-success');
            setTimeout(() => {
                addBtn.textContent = 'Add to cart';
                addBtn.classList.remove('btn-success');
                addBtn.classList.add('btn-primary');
            }, 1500);
        } catch (err) {
            alert('Could not add item: ' + err.message);
        }
    }

    const removeBtn = e.target.closest('[data-remove-from-cart]');
    if (removeBtn) {
        e.preventDefault();
        if (!confirm('Remove this item from your cart?')) return;
        try {
            const res = await postForm(removeBtn.dataset.endpoint, {
                product_id: removeBtn.dataset.removeFromCart,
            });
            refreshBadge(res.cart_count);
            location.reload();
        } catch (err) {
            alert('Could not remove item: ' + err.message);
        }
    }
});

document.addEventListener('change', async (e) => {
    const qtyInput = e.target.closest('[data-update-cart]');
    if (!qtyInput) return;

    try {
        const res = await postForm(qtyInput.dataset.endpoint, {
            product_id: qtyInput.dataset.updateCart,
            quantity:   qtyInput.value,
        });
        refreshBadge(res.cart_count);
        location.reload();
    } catch (err) {
        alert('Could not update cart: ' + err.message);
    }
});
