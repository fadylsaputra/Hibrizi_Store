<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['nama_produk']) ?> Hibrizida Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/detail-produk.css?v=3">
    <link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=3">
</head>
<body>
<?php
    // Pesan WhatsApp otomatis berisi produk yang sedang dilihat.
    $waMessage = 'Halo Hibrizi Store, saya tertarik dengan ' . $product['nama_produk']
        . ' (Rp ' . number_format((float) $product['harga'], 0, ',', '.') . '). Apakah masih tersedia?';
?>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

    <div class="detail-wrap">

        <div class="detail-photo">
            <img
                src="/App/Public/Uploads/<?= htmlspecialchars(basename((string) ($product['foto'] ?? '')), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($product['nama_produk']) ?>"
            >
        </div>

        <div class="detail-info">

            <h1><?= htmlspecialchars($product['nama_produk']) ?></h1>

            <div class="detail-price">
                Rp <?= number_format($product['harga'], 0, ',', '.') ?>
            </div>

            <?php if ((int) $product['stok'] > 0): ?>
                <span class="badge badge-ok">Stok tersedia: <?= (int) $product['stok'] ?></span>
            <?php else: ?>
                <span class="badge badge-out">Stok habis</span>
            <?php endif; ?>

            <h3>Spesifikasi</h3>

            <table class="spec-table">
                <tr><th>Merek</th><td><?= htmlspecialchars($product['merek']) ?></td></tr>
                <tr><th>Kondisi</th><td><?= htmlspecialchars($product['kondisi']) ?></td></tr>
                <tr><th>Warna</th><td><?= htmlspecialchars($product['warna'] ?: '-') ?></td></tr>
                <tr><th>RAM</th><td><?= htmlspecialchars($product['ram']) ?></td></tr>
                <tr><th>Memori Internal</th><td><?= htmlspecialchars($product['memori_internal']) ?></td></tr>
            </table>

            <?php if (!empty($product['deskripsi'])): ?>
                <h3>Deskripsi</h3>
                <p><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>
            <?php endif; ?>

            <?php if ((int) $product['stok'] > 0): ?>
                <a class="order-button"
                   href="index.php?action=buat-pesanan&id=<?= (int) $product['id'] ?>">
                    Buat Pesanan
                </a>
            <?php else: ?>
                <span class="order-button disabled">Stok Habis</span>
            <?php endif; ?>

            <div class="detail-feature-actions" data-product-id="<?= (int) $product['id'] ?>" data-product="<?= htmlspecialchars(json_encode(array_diff_key($product, ['harga_modal' => true]), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8') ?>">
                <?php $detailWished = in_array((int) $product['id'], hibrizi_keranjang_ids(), true); ?>
                <button type="button" class="feature-action js-keranjang<?= $detailWished ? ' is-active' : '' ?>" data-label aria-pressed="<?= $detailWished ? 'true' : 'false' ?>"><i class="bi <?= $detailWished ? 'bi-cart-check-fill' : 'bi-cart-plus' ?>" aria-hidden="true"></i> <?= $detailWished ? 'Ada di Keranjang' : 'Tambah ke Keranjang' ?></button>
            </div>

            <a class="back-link" href="index.php?action=beranda">&larr; Kembali ke katalog</a>

        </div>

    </div>

    <?php if (!empty($recommendedProducts)): ?>
        <section class="recommended-section">
            <div class="recommended-heading"><span>REKOMENDASI</span><h2>Produk Serupa</h2><p>Pilihan lain berdasarkan kategori dan merek produk ini.</p></div>
            <div class="product-container">
                <?php foreach ($recommendedProducts as $product): ?>
                    <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
