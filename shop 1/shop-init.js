/**
 * PharmaHub – Shop page initialisation
 */
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();

    // Wire up Add-to-Cart buttons
    document.querySelectorAll('.add-to-cart[data-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const { id, name, price, image } = btn.dataset;
            addToCart(id, name, price, image);
        });
    });

    // Show Login / Logout dynamically
    const authBtn = document.getElementById('nav-auth-btn');
    if (authBtn) {
        // We use a session-check endpoint to know login state
        fetch('../login_registers/session_check.php')
            .then(r => r.json())
            .then(data => {
                if (data.logged_in) {
                    authBtn.innerHTML = `<a href="../login_registers/login_register.php?logout=1">Logout (${data.name})</a>`;
                } else {
                    authBtn.innerHTML = `<a href="../login_registers/index.php">Login</a>`;
                }
            })
            .catch(() => {
                authBtn.innerHTML = `<a href="../login_registers/index.php">Login</a>`;
            });
    }
});
