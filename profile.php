<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Значения по умолчанию
$user['phone'] = $user['phone'] ?? '';
$user['address'] = $user['address'] ?? '';
?>

<div class="container py-5">
    <div class="row">
        <!-- Левое меню -->
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 90px; height: 90px; font-size: 2.8rem;">
                        👤
                    </div>
                    <h5><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <div class="list-group list-group-flush">
                    <a href="profile.php" class="list-group-item list-group-item-action active">Профиль</a>
                </div>
            </div>
        </div>

        <!-- Основная информация -->
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-light">Личные данные</h4>
                </div>
                <div class="card-body">
                    <form id="profileForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Имя и фамилия</label>
                                <input type="text" class="form-control" id="name" 
                                       value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Телефон</label>
                                <input type="tel" class="form-control" id="phone" 
                                       value="<?= htmlspecialchars($user['phone']) ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Адрес доставки</label>
                            <textarea class="form-control" id="address" rows="3"><?= htmlspecialchars($user['address']) ?></textarea>
                        </div>
                        
                        <button type="button" onclick="saveProfile()" class="btn btn-dark px-5 py-2">
                            Сохранить изменения
                        </button>
                        <a href="/photocenter/logout.php" class="nav-link text-danger">
    Выйти
</a>
                    </form>
                </div>
            </div>

<!-- История заказов -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-light">История заказов</h5>
    </div>
    <div class="card-body">
        <?php
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user']['id']]);
        $orders = $stmt->fetchAll();
        ?>
        <?php if (empty($orders)): ?>
            <p class="text-muted">У вас пока нет заказов.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>№ Заказа</th>
                            <th>Дата</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td>YP-<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            <td><?= number_format($order['total'], 0, ',', ' ') ?> ₽</td>
                            <td>
                                <span class="badge bg-<?= $order['status'] === 'completed' ? 'success' : 'primary' ?>">
                                    <?= $order['status'] === 'new' ? 'Новый' : 
                                        ($order['status'] === 'completed' ? 'Выполнен' : 'В обработке') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
        </div>
    </div>
</div>

<script>
function saveProfile() {
    alert('✅ Изменения успешно сохранены!');
}
</script>

<?php include 'includes/footer.php'; ?>