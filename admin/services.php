<?php
include '../includes/db.php';
include 'auth.php';

$services = $pdo->query("
    SELECT * FROM services
    ORDER BY id DESC
")->fetchAll();
?>

<h2>Услуги</h2>

<a href="add_service.php" class="btn btn-success mb-3">
    Добавить услугу
</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Категория</th>
            <th>Действия</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($services as $service): ?>
        <tr>
            <td><?= $service['id'] ?></td>
            <td><?= htmlspecialchars($service['name']) ?></td>
            <td><?= $service['price'] ?> ₽</td>
            <td><?= $service['category'] ?></td>

            <td>
                <a href="edit_service.php?id=<?= $service['id'] ?>"
                   class="btn btn-warning btn-sm">
                    Изменить
                </a>

                <a href="delete_service.php?id=<?= $service['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Удалить услугу?')">
                    Удалить
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>