const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');
let qtyTimers = {};

function updateQtyDebounced(id, qty) {
    clearTimeout(qtyTimers[id]);

    qtyTimers[id] = setTimeout(() => {
        updateQty(id, qty);
    }, 300); // 300ms = UX sweet spot
}

function changeQty(id, delta) {
    const input = document.querySelector(`.qty-input[data-id="${id}"]`);
    if (!input) return;

    let qty = parseInt(input.value) || 1;
    qty = Math.max(1, qty + delta);

    input.value = qty;

    updateQtyDebounced(id, qty);
}

function updateQty(id, qty) {
    const cartWrapper = document.getElementById('cart-wrapper');
    const updateUrl = cartWrapper.dataset.updateUrl;
    fetch(updateUrl, {
        method: "POST",
        headers: {
            "content-type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: JSON.stringify({
            product_id: id,
            quantity: qty
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('subtotal-' + id).innerText = 'Rp' + data.subtotal;
        document.getElementById('cart-total').innerText = 'Rp' + data.total;
    });
}

function showToast(message, type = "success") {
    const toastEl = document.getElementById("appToast");
    const toastBody = document.getElementById("toast-message");

    toastBody.innerText = message;
    toastEl.className = `toast align-items-center text-bg-${type} border-0`;

    const toast = new bootstrap.Toast(toastEl, { delay: 2500 });
    toast.show();
}

document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('input', function () {
        updateQty(this.dataset.id, this.value);
    });
});
