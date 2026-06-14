<?php
session_start();
include 'includes/db.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user']['id'] ?? null;

if (empty($user_id)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Необходимо войти в аккаунт'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$total = floatval($data['total'] ?? 0);

if ($total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Корзина пуста']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total, status) 
        VALUES (?, ?, 'new')
    ");
    
    $stmt->execute([$user_id, $total]);
    $order_id = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Заказ успешно создан'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка базы данных'
    ]);
}
?>