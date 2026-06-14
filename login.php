<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-light">Вход в аккаунт</h3>
                    
                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="loginEmail" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="loginPassword" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-3">Войти</button>
                    </form>

                    <div class="text-center my-4">
                        <small class="text-muted">или</small>
                    </div>

                    <button onclick="toggleForm()" id="switchBtn" class="btn btn-outline-dark w-100">
                        Создать новый аккаунт
                    </button>
                </div>
            </div>

            <!-- Форма регистрации -->
            <div class="card shadow-sm border-0 mt-4" id="registerCard" style="display: none;">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-light">Регистрация</h3>
                    
                    <form id="registerForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Имя</label>
                                <input type="text" class="form-control" id="regName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Фамилия</label>
                                <input type="text" class="form-control" id="regSurname" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="regEmail" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="regPassword" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-3">Зарегистрироваться</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Переключение форм
function toggleForm() {
    const loginCard = document.querySelector('.card:not(#registerCard)');
    const registerCard = document.getElementById('registerCard');
    const switchBtn = document.getElementById('switchBtn');

    if (registerCard.style.display === 'none') {
        registerCard.style.display = 'block';
        loginCard.style.display = 'none';
        switchBtn.textContent = 'Вернуться ко входу';
    } else {
        registerCard.style.display = 'none';
        loginCard.style.display = 'block';
        switchBtn.textContent = 'Создать новый аккаунт';
    }
}

// Регистрация
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const data = {
        name: document.getElementById('regName').value.trim(),
        surname: document.getElementById('regSurname').value.trim(),
        email: document.getElementById('regEmail').value.trim(),
        password: document.getElementById('regPassword').value
    };

    const response = await fetch('register_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });

    const result = await response.json();

    if (result.success) {
        alert('✅ Регистрация прошла успешно! Теперь вы можете войти.');
        toggleForm();
    } else {
        alert(result.message || 'Ошибка регистрации');
    }
});


// Вход
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;

    const response = await fetch('login_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: email,
            password: password
        })
    });

    const result = await response.json();

    if (result.success) {
        alert('✅ Вы успешно вошли в аккаунт!');
        window.location.href = 'index.php';
    } else {
        alert(result.message);
    }
});

</script>

<?php include 'includes/footer.php'; ?>