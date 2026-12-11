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

    <h1 class="page-title">Katalog <?= htmlspecialchars($judul) ?></h1>

    <link rel="stylesheet" href="/App/Public/CSS/pages/kategori.css">

    <form class="filter-panel" method="GET" action="index.php">
      <input type="hidden" name="action" value="<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>">
      <input type="search" name="q" value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari di kategori <?= htmlspecialchars($judul) ?>..." aria-label="Cari di kategori" style="width:100%;max-width:420px;padding:10px 12px;margin-bottom:14px;border:1px solid #ccc;border-radius:8px">
      <div class="filter-groups">
        <?php
          $filterLabels = [
            'garansi' => 'Garansi', 'ram' => 'RAM', 'warna' => 'Warna',
            'kondisi' => 'Kondisi', 'memori_internal' => 'Storage / Memori'
          ];
          foreach ($filterOptions as $field => $options):
            if (empty($options)) continue;
        ?>
          <div class="filter-group">
            <h3><?= htmlspecialchars($filterLabels[$field] ?? $field) ?></h3>
            <?php foreach ($options as $option): ?>
              <label class="filter-option">
                <input type="checkbox" name="<?= htmlspecialchars($field) ?>[]"
                       value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                       <?= in_array($option, $filters[$field] ?? [], true) ? 'checked' : '' ?>>
                <?= htmlspecialchars($option) ?>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="filter-actions">
        <button type="submit">Terapkan Filter</button>
        <a href="index.php?action=<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>">Reset</a>
      </div>
    </form>

    <div class="product-container">

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <img
                    src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                    alt="<?= htmlspecialchars($product['nama_produk']) ?>"
                >

                <h3><?= htmlspecialchars($product['nama_produk']) ?></h3>
                <p><?= htmlspecialchars($product['merek']) ?></p>

                <h4>Rp <?= number_format($product['harga'], 0, ',', '.') ?></h4>

                <p>
                    RAM: <?= htmlspecialchars($product['ram']) ?>
                    |
                    Storage: <?= htmlspecialchars($product['memori_internal']) ?>
                </p>

                <p>Kondisi: <?= htmlspecialchars($product['kondisi']) ?></p>

                <a class="detail-link"
                   href="index.php?action=detail-produk&id=<?= (int) $product['id'] ?>">
                    Detail Produk
                </a>

            </div>

        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <p>Belum ada produk <?= htmlspecialchars($judul) ?>.</p>
        <?php endif; ?>

    </div>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
