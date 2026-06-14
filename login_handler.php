<?php

session_start();
include 'includes/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (!$email || !$password) {
    echo json_encode([
        'success' => false,
        'message' => 'Заполните все поля'
    ]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE email = ?
");

$stmt->execute([$email]);

$user = $stmt->fetch();

if (!$user) {
    echo json_encode([
        'success' => false,
        'message' => 'Пользователь не найден'
    ]);
    exit;
}

if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Неверный пароль'
    ]);
    exit;
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'role' => $user['role']
];

echo json_encode([
    'success' => true
]);