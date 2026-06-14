<?php
include '../includes/db.php';
include 'auth.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    SELECT * FROM services
    WHERE id = ?
");

$stmt->execute([$id]);

$service = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("
        UPDATE services
        SET
            name=?,
            description=?,
            price=?,
            category=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['price'],
        $_POST['category'],
        $id
    ]);

    header('Location: services.php');
    exit;
}
?>