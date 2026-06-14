<?php
include '../includes/db.php';
include '../includes/header.php';
include 'auth.php';
?>

<div class="container py-5">
    <h2>Панель администратора</h2>

    <div class="list-group mt-4">
        <a href="services.php" class="list-group-item list-group-item-action">
            Управление услугами
        </a>

        <a href="orders.php" class="list-group-item list-group-item-action">
            Заказы
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>