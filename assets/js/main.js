// assets/js/main.js — Финальная версия
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Обновление счётчика корзины
function updateCartCount() {
    const countEl = document.getElementById('cartCount');
    if (countEl) countEl.textContent = cart.length;
}

// Добавление в корзину (один раз)
function addToCart(id) {
    const card = document.querySelector(`.add-to-cart[data-id="${id}"]`).closest('.card');
    if (!card) return;

    const name = card.querySelector('.card-title').textContent.trim();
    const priceEl = card.querySelector('.fs-4, .fw-bold');
    const price = parseFloat(priceEl.textContent.replace(/\s+/g, ''));

    const existing = cart.find(item => item.id == id);
    if (existing) {
        existing.quantity = (existing.quantity || 1) + 1;
    } else {
        cart.push({ id: parseInt(id), name: name, price: price, quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();

    // Красивое уведомление
    showToast(`${name} добавлен в корзину`);
}

function showToast(message) {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; bottom: 20px; right: 20px; 
        background: #2c2c2c; color: white; padding: 14px 20px; 
        border-radius: 8px; z-index: 10000; box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2200);
}

// Глобальный обработчик (чтобы не дублировался)
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('add-to-cart')) {
        e.preventDefault();
        const id = e.target.getAttribute('data-id');
        if (id) addToCart(id);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
});