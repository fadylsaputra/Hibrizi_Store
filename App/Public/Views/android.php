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

    <h1 class="page-title">Katalog Android</h1>

    <link rel="stylesheet" href="/App/Public/CSS/pages/android.css">

    
<form
    class="filter-panel"
    id="filterPanel"
    method="GET"
    action="index.php"
    hidden
>
    <input
        type="hidden"
        name="action"
        value="<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>"
    >

    <!-- Mempertahankan kata pencarian -->
    <input
        type="hidden"
        name="q"
        value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="filter-groups">

        <?php
            $filterLabels = [
                'garansi' => 'Garansi',
                'ram' => 'RAM',
                'warna' => 'Warna',
                'kondisi' => 'Kondisi',
                'memori_internal' => 'Storage / Memori'
            ];

            foreach ($filterOptions as $field => $options):
                if (empty($options)) continue;
        ?>

            <div class="filter-group">

                <h3>
                    <?= htmlspecialchars($filterLabels[$field] ?? $field) ?>
                </h3>

                <?php foreach ($options as $option): ?>

                    <label class="filter-option">

                        <input
                            type="checkbox"
                            name="<?= htmlspecialchars($field) ?>[]"
                            value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                            <?= in_array($option, $filters[$field] ?? [], true) ? 'checked' : '' ?>
                        >

                        <?= htmlspecialchars($option) ?>

                    </label>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="filter-actions">

        <button type="submit">
            Terapkan Filter
        </button>

        <a href="index.php?action=<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>">
            Reset
        </a>

    </div>

</form>

    <section class="catalog-unsaved-section" aria-labelledby="unsavedCatalogTitle">
        <div class="product-container catalog-unsaved-products" id="catalogUnsavedProducts">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products)): ?>
            <p class="catalog-section-empty">Belum ada produk <?= htmlspecialchars($judul) ?>.</p>
        <?php endif; ?>
    </section>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
