<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Проверка авторизации
if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<div class="container py-5">
    <div class="row">
        <!-- Контактные данные -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5>Контактные данные</h5>
                </div>
                <div class="card-body">
                    <form id="orderForm">
                        <div class="mb-3">
                            <label class="form-label">Имя и фамилия</label>
                            <input type="text" class="form-control" id="name" 
                                   value="<?= htmlspecialchars($user['name'] ?? 'Пользователь') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-control" id="phone" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Адрес доставки</label>
                            <textarea class="form-control" id="address" rows="3" required></textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Сводка заказа -->
        <div class="col-lg-5">
            <div class="card shadow-sm sticky-top" style="top: 90px;">
                <div class="card-header bg-white">
                    <h5>Ваш заказ</h5>
                </div>
                <div class="card-body" id="cartSummary"></div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between fs-5 mb-3">
                        <strong>Итого:</strong>
                        <strong id="totalPrice"></strong>
                    </div>
                    <button onclick="placeOrder()" class="btn btn-dark w-100 py-3">
                        Подтвердить и оплатить
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function renderCartSummary() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    let html = '';
    let total = 0;

    cart.forEach(item => {
        const sum = item.price * (item.quantity || 1);
        total += sum;
        html += `<div class="d-flex justify-content-between mb-2">
                    <div>${item.name} ×${item.quantity || 1}</div>
                    <div>${sum.toLocaleString('ru-RU')} ₽</div>
                 </div>`;
    });

    document.getElementById('cartSummary').innerHTML = html || '<p class="text-muted">Корзина пуста</p>';
    document.getElementById('totalPrice').textContent = total.toLocaleString('ru-RU') + ' ₽';
}

async function placeOrder() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) return alert("Корзина пуста!");

    const total = cart.reduce((sum, item) => sum + item.price * (item.quantity || 1), 0);

    const data = {
        total: total,
        address: document.getElementById('address').value.trim(),
        phone: document.getElementById('phone').value.trim()
    };

    const response = await fetch('checkout_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });

    const result = await response.json();

    if (result.success) {
        alert(`✅ Заказ №${result.order_id} успешно оформлен!`);
        localStorage.removeItem('cart');
        window.location.href = 'profile.php';
    } else {
        alert(result.message || 'Ошибка оформления');
    }
}

document.addEventListener('DOMContentLoaded', renderCartSummary);
</script>

<?php include 'includes/footer.php'; ?>