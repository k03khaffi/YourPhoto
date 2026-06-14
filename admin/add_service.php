<?php
include '../includes/db.php';
include 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("
        INSERT INTO services
        (name, description, price, category)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['price'],
        $_POST['category']
    ]);

    header('Location: services.php');
    exit;
}
?>

<form method="post">

    <input type="text"
           name="name"
           class="form-control mb-3"
           placeholder="Название">

    <textarea name="description"
              class="form-control mb-3"></textarea>

    <input type="number"
           name="price"
           class="form-control mb-3">

    <input type="text"
           name="category"
           class="form-control mb-3">

    <button class="btn btn-success">
        Добавить
    </button>

</form>