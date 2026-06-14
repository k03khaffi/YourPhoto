<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<div class="container py-5">
    <h2 class="mb-4">Корзина</h2>

    <div id="cartContainer" class="row">
    </div>

    <div class="row mt-4">
        <div class="col-lg-8">
            <a href="catalog.php" class="btn btn-outline-dark">← Продолжить покупки</a>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fs-5">Итого:</span>
                        <strong id="cartTotal" class="fs-4"></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-dark w-100 py-3 fs-5">
                        Оформить заказ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
function renderCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const container = document.getElementById('cartContainer');
    let html = '';
    let total = 0;

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">Ваша корзина пуста</h4>
                <a href="catalog.php" class="btn btn-dark mt-3">Перейти в каталог</a>
            </div>
        `;
        document.getElementById('cartTotal').textContent = '0 ₽';
        return;
    }

    cart.forEach((item, index) => {
        const itemTotal = item.price * (item.quantity || 1);
        total += itemTotal;

        html += `
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-1">${item.name}</h6>
                                <small class="text-muted">Цена за единицу: ${item.price.toLocaleString('ru-RU')} ₽</small>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-sm" style="max-width: 140px;">
                                    <button class="btn btn-outline-secondary" onclick="changeQuantity(${index}, -1)">–</button>
                                    <input type="text" class="form-control text-center" value="${item.quantity || 1}" readonly>
                                    <button class="btn btn-outline-secondary" onclick="changeQuantity(${index}, 1)">+</button>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <strong>${itemTotal.toLocaleString('ru-RU')} ₽</strong>
                            </div>
                            <div class="col-md-1 text-end">
                                <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    document.getElementById('cartTotal').textContent = total.toLocaleString('ru-RU') + ' ₽';
}

function changeQuantity(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (!cart[index]) return;

    cart[index].quantity = (cart[index].quantity || 1) + change;
    if (cart[index].quantity < 1) cart[index].quantity = 1;

    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartCount();
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartCount();
}

document.addEventListener('DOMContentLoaded', () => {
    renderCart();
});
</script>

<?php include 'includes/footer.php'; ?>