<?php

include '../includes/db.php';
include 'auth.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM services
    WHERE id=?
");

$stmt->execute([$id]);

header('Location: services.php');