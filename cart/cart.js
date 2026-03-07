/**
 * PharmaHub – Cart Page
 * Reads cart from localStorage, renders table, handles qty changes & removal.
 */

const CART_KEY     = 'pharmahub_cart';
const SHIPPING_FEE = 20;

function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch { return []; }
}
function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
}
function updateCartCount() {
    const total = getCart().reduce((s, i) => s + i.qty, 0);
    document.querySelectorAll('.cart-count').forEach(el => el.textContent = total);
}

function renderCart() {
    const cart    = getCart();
    const tbody   = document.getElementById('cart-items');
    const subtotalEl = document.getElementById('cart-subtotal');
    const totalEl    = document.getElementById('cart-total');

    if (!tbody) return;

    if (cart.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px">
            Your cart is empty. <a href="../shop 1/shop.html">Continue Shopping</a></td></tr>`;
        if (subtotalEl) subtotalEl.textContent = 'Ghc0.00';
        if (totalEl)    totalEl.textContent    = `Ghc${SHIPPING_FEE}.00`;
        updateCartCount();
        return;
    }

    let subtotal = 0;
    tbody.innerHTML = cart.map((item, idx) => {
        const lineTotal = item.price * item.qty;
        subtotal += lineTotal;
        return `
        <tr data-idx="${idx}">
            <td><img src="${item.image}" alt="${item.name}" width="80" onerror="this.src='../home/img/logo.jpg'"></td>
            <td>${item.name}</td>
            <td>Ghc${item.price.toFixed(2)}</td>
            <td>
                <input type="number" value="${item.qty}" min="1" class="quantity-input"
                    style="width:60px;padding:4px;border:1px solid #ccc;border-radius:4px"
                    onchange="updateQty(${idx}, this.value)">
            </td>
            <td>Ghc${lineTotal.toFixed(2)}</td>
            <td>
                <button class="remove-btn" onclick="removeItem(${idx})">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');

    if (subtotalEl) subtotalEl.textContent = `Ghc${subtotal.toFixed(2)}`;
    if (totalEl)    totalEl.textContent    = `Ghc${(subtotal + SHIPPING_FEE).toFixed(2)}`;
    updateCartCount();
}

function updateQty(idx, val) {
    const cart = getCart();
    const qty  = parseInt(val);
    if (qty < 1) return;
    cart[idx].qty = qty;
    saveCart(cart);
    renderCart();
}

function removeItem(idx) {
    const cart = getCart();
    cart.splice(idx, 1);
    saveCart(cart);
    renderCart();
}

document.addEventListener('DOMContentLoaded', renderCart);
