<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Hibrizi Store</title>
    <?php require APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=3">
</head>
<body data-feature-page="<?= htmlspecialchars($featureKey) ?>">
    <?php require APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>
    <main class="feature-page-wrap">

        <div class="feature-page-heading">
            <span class="feature-eyebrow">TERSIMPAN</span>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p class="feature-note">Semua HP yang kamu simpan di akunmu akan terkumpul di sini.</p>
        </div>

        <?php if (!empty($pageLoadError)): ?>
            <p class="feature-empty" role="status">Keranjang sedang sulit dimuat. Silakan muat ulang beberapa saat lagi.</p>
        <?php else: ?>
            <p class="feature-empty" <?= empty($products) ? '' : 'hidden' ?>>
                Belum ada produk di keranjang. Silakan pilih produk dari
                <a href="index.php?action=beranda">katalog</a> terlebih dahulu.
            </p>
        <?php endif; ?>

        <div class="product-container feature-page-products">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </main>
    <?php require APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>
</body>
</html>
