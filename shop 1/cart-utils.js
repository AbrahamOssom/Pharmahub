/**
 * PharmaHub – Shared Cart Utilities
 * Shared across shop, quick-view, and cart pages.
 */

const CART_KEY = 'pharmahub_cart';

function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch { return []; }
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function updateCartCount() {
    const cart  = getCart();
    const total = cart.reduce((sum, item) => sum + item.qty, 0);
    document.querySelectorAll('.cart-count').forEach(el => el.textContent = total);
}

function addToCart(id, name, price, image) {
    const cart  = getCart();
    const index = cart.findIndex(item => item.id === id);
    if (index > -1) {
        cart[index].qty += 1;
    } else {
        cart.push({ id, name, price: parseFloat(price), image, qty: 1 });
    }
    saveCart(cart);
    updateCartCount();
    showCartToast(`${name} added to cart`);
}

function showCartToast(msg) {
    let toast = document.getElementById('cart-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cart-toast';
        toast.style.cssText = [
            'position:fixed','bottom:24px','right:24px','background:#0d9488',
            'color:#fff','padding:12px 20px','border-radius:8px',
            'font-family:Poppins,sans-serif','font-size:14px',
            'box-shadow:0 4px 12px rgba(0,0,0,.2)','z-index:9999',
            'opacity:1','transition:opacity .3s'
        ].join(';');
        document.body.appendChild(toast);
    }
    toast.textContent  = msg;
    toast.style.opacity = '1';
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.style.opacity = '0', 2500);
}
