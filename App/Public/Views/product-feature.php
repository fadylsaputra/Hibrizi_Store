<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Hibrizi Store</title>
    <?php require APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=2">
</head>
<body data-feature-page="<?= htmlspecialchars($featureKey) ?>">
    <?php require APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>
    <main class="feature-page-wrap">
        
        <p class="feature-note">Semua HP yang kamu simpan akan terkumpul di sini.</p>
        <p class="feature-empty" hidden>Belum ada produk di halaman ini. Silakan pilih produk dari katalog terlebih dahulu.</p>
        <div class="product-container feature-page-products">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </main>
    <?php require APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>
</body>
</html>
