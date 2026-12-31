<?php
require_once APP_ROOT . '/App/Models/KeranjangModel.php';

$productPhoto = basename((string) ($product['foto'] ?? ''));
$productWebp = pathinfo($productPhoto, PATHINFO_FILENAME) . '.webp';
$productWebpExists = $productWebp !== '.webp'
    && is_file(APP_ROOT . '/App/Public/Uploads/' . $productWebp);
$productJson = htmlspecialchars(
    json_encode(array_diff_key($product, ['harga_modal' => true]), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP),
    ENT_QUOTES,
    'UTF-8'
);
$productWished = in_array((int) ($product['id'] ?? 0), hibrizi_keranjang_ids(), true);
$productImageCount = (int) ($product['image_count'] ?? 1);
?>
<div class="product-card feature-product-card" data-product-id="<?= (int) ($product['id'] ?? 0) ?>" data-product="<?= $productJson ?>">
    <div class="product-card-media">
        <picture>
            <?php if ($productWebpExists): ?>
                <source type="image/webp" srcset="/App/Public/Uploads/<?= htmlspecialchars($productWebp, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <img
                src="/App/Public/Uploads/<?= htmlspecialchars($productPhoto, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($product['nama_produk'] ?? 'Produk Hibrizi Store', ENT_QUOTES, 'UTF-8') ?>"
                width="600" height="750"
                loading="lazy" decoding="async" fetchpriority="low"
            >
        </picture>
        <?php if ($productImageCount > 1): ?>
            <span class="product-photo-badge" title="<?= $productImageCount ?> foto tersedia">
                <i class="bi bi-images" aria-hidden="true"></i> <?= $productImageCount ?>
            </span>
        <?php endif; ?>
    </div>
    <h3><?= htmlspecialchars($product['nama_produk'] ?? '') ?></h3>
    <p><?= htmlspecialchars($product['merek'] ?? '') ?></p>
    <h4>Rp <?= number_format((float) ($product['harga'] ?? 0), 0, ',', '.') ?></h4>
    <?php if ((int) ($product['stok'] ?? 0) > 0): ?>
        <p class="product-stock available">Stok tersedia: <?= (int) $product['stok'] ?></p>
    <?php else: ?>
        <p class="product-stock empty">Stok habis</p>
    <?php endif; ?>
    <p>RAM: <?= htmlspecialchars($product['ram'] ?? '-') ?> | Storage: <?= htmlspecialchars($product['memori_internal'] ?? '-') ?></p>
    <p>Kondisi: <?= htmlspecialchars($product['kondisi'] ?? '-') ?></p>
    <div class="product-card-actions">
        <a class="detail-link" href="index.php?action=detail-produk&amp;id=<?= (int) ($product['id'] ?? 0) ?>">Detail Produk</a>
        <button type="button"
                class="feature-action js-keranjang<?= $productWished ? ' is-active' : '' ?>"
                aria-label="<?= $productWished ? 'Hapus dari keranjang' : 'Tambah ke keranjang' ?>"
                aria-pressed="<?= $productWished ? 'true' : 'false' ?>"
                title="Keranjang"><i class="bi <?= $productWished ? 'bi-cart-check-fill' : 'bi-cart-plus' ?>" aria-hidden="true"></i></button>
    </div>
</div>
