
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YourPhoto — Печать воспоминаний</title>

</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero d-flex align-items-center text-white" style="background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://picsum.photos/id/1015/1920/1080') center/cover; height: 85vh;">
        <div class="container text-center">
            <h1 class="display-3 fw-light mb-3">YourPhoto</h1>
            <p class="lead fs-4">Сохраняем моменты. Печатаем воспоминания.</p>
            <a href="catalog.php" class="btn btn-outline-light btn-lg px-5 py-3">Каталог услуг</a>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>