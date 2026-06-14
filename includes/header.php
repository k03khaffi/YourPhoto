<?php
require('db.php');
$isLoggedIn = isset($_SESSION['user']);
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-dark" href="index.php">
            YourPhoto
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/photocenter/index.php">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="/photocenter/catalog.php">Каталог</a></li>
                <li class="nav-item"><a class="nav-link" href="/photocenter/about.php">О нас</a></li>
                <li class="nav-item"><a class="nav-link" href="/photocenter/contacts.php">Контакты</a></li>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <a href="cart.php" class="position-relative text-dark me-3">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                        0
                    </span>
                </a>
                <?php if($isLoggedIn): ?>
                    <a href="/photocenter/profile.php" class="btn btn-outline-dark d-flex align-items-center gap-2">
                        <i class="fas fa-user"></i>
                        <span>Мой аккаунт</span>
                    </a>
                <?php else: ?>
                    <a href="/photocenter/login.php" class="btn btn-outline-dark d-flex align-items-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Войти</span>
                    </a>
                <?php endif; ?>
                <?php if (
    isset($_SESSION['user']) &&
    ($_SESSION['user']['role'] ?? '') === 'admin'
): ?>

    <a class="nav-link" href="/photocenter/admin/index.php">
        Админ-панель
    </a>

<?php endif; ?>
            </div>
        </div>
    </div>
</nav>