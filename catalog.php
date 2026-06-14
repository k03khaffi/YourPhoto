<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="display-5 fw-light">Каталог услуг</h2>
            <p class="lead text-muted">Печать фотографий • Проявка плёнки • Реставрация • Фото на документы • Выезд фотографа</p>
        </div>
    </div>

    <!-- Фильтры по категориям -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2 justify-content-center" id="categoryFilters">
                <button class="btn btn-outline-dark active" data-category="all">Все услуги</button>
                <button class="btn btn-outline-dark" data-category="print">Печать фото</button>
                <button class="btn btn-outline-dark" data-category="film">Проявка плёнки</button>
                <button class="btn btn-outline-dark" data-category="restore">Реставрация</button>
                <button class="btn btn-outline-dark" data-category="doc">Фото на документы</button>
                <button class="btn btn-outline-dark" data-category="photo">Выезд фотографа</button>
            </div>
        </div>
    </div>

    <!-- Поиск -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-6">
            <input type="text" id="searchInput" class="form-control form-control-lg rounded-pill py-3 px-4" 
                   placeholder="Поиск услуги...">
        </div>
    </div>

    <!-- Сетка карточек -->
    <div class="row g-4" id="servicesContainer">
        <?php 
        $stmt = $pdo->query("SELECT * FROM services ORDER BY name");
        $services = $stmt->fetchAll();

        foreach($services as $service): 
        ?>
        <div class="col-md-6 col-lg-4 service-card" 
             data-name="<?= strtolower(htmlspecialchars($service['name'] . ' ' . ($service['description'] ?? ''))) ?>"
             data-category="<?= htmlspecialchars($service['category'] ?? 'other') ?>">
            
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                <img src="https://picsum.photos/id/<?= 1015 + ($service['id'] % 40) ?>/600/400" 
                     class="card-img-top" alt="<?= htmlspecialchars($service['name']) ?>">
                
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title"><?= htmlspecialchars($service['name']) ?></h5>
                    <p class="card-text text-muted flex-grow-1">
                        <?= htmlspecialchars($service['description'] ?? '') ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-end mt-auto">
                        <span class="fs-4 fw-bold"><?= number_format($service['price'], 0, ',', ' ') ?> ₽</span>
                        <button class="btn btn-dark add-to-cart" data-id="<?= $service['id'] ?>">
                            В корзину
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
// Фильтрация по категории + поиск
function filterServices() {
    const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
    const activeCategory = document.querySelector('#categoryFilters .btn.active').dataset.category;

    document.querySelectorAll('.service-card').forEach(card => {
        const name = card.getAttribute('data-name');
        const category = card.getAttribute('data-category');

        const matchesSearch = name.includes(searchQuery);
        const matchesCategory = (activeCategory === 'all') || (category === activeCategory);

        card.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
    });
}

// Обработчики
document.getElementById('searchInput').addEventListener('input', filterServices);

document.querySelectorAll('#categoryFilters button').forEach(btn => {
    btn.addEventListener('click', function() {
        // Убираем active у всех
        document.querySelectorAll('#categoryFilters button').forEach(b => b.classList.remove('active'));
        // Добавляем active текущей
        this.classList.add('active');
        filterServices();
    });
});

</script>

<?php include 'includes/footer.php'; ?>