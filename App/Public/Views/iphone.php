<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?>  HibriziStore</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
</head>
<body>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

    <h1 class="page-title">Katalog iPhone</h1>

    <link rel="stylesheet" href="/App/Public/CSS/pages/iphone.css">

    
<?php $filterAction = $kategori; require APP_ROOT . '/App/Public/Views/partials/filter-panel.php'; ?>


    <section class="catalog-keranjang-section" aria-labelledby="keranjangCatalogTitle">
        <div class="product-container catalog-unsaved-products" id="catalogUnsavedProducts">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products)): ?>
            <p class="catalog-section-empty">Belum ada produk <?= htmlspecialchars($judul) ?>.</p>
        <?php endif; ?>
    </section>

    <?php $waKategori = 'iPhone'; require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
