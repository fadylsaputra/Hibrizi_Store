<?php
$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$detailImages = !empty($galleryImages) && is_array($galleryImages)
    ? array_values(array_unique(array_filter(array_map(static fn($f) => basename((string) $f), $galleryImages))))
    : (empty($product['foto']) ? [] : [basename((string) $product['foto'])]);
$imageCount = count($detailImages);
$mainImage = $detailImages[0] ?? '';
$mainWebp = pathinfo($mainImage, PATHINFO_FILENAME) . '.webp';
$mainWebpExists = $mainImage !== '' && $mainWebp !== '.webp'
    && is_file(APP_ROOT . '/App/Public/Uploads/' . $mainWebp);
$produkKategori = $product['kategori'] ?? 'Android';
// Pesan WhatsApp otomatis berisi produk yang sedang dilihat & mengarah ke admin kategori terkait.
$waMessage = 'Halo Admin ' . $produkKategori . ' Hibrizi Store, saya tertarik dengan ' . $product['nama_produk']
    . ' (Rp ' . number_format((float) $product['harga'], 0, ',', '.') . '). Apakah masih tersedia?';
$waKategori = $produkKategori;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($product['nama_produk']) ?>  Hibrizi Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/detail-produk.css?v=4">
    <link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=3">
</head>
<body>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

    <div class="detail-wrap">

        <!-- GALERI MULTI-FOTO PRODUK -->
        <div class="detail-gallery" data-gallery-count="<?= $imageCount ?>">
            <div class="detail-photo">
                <?php if ($mainImage !== ''): ?>
                    <img
                        id="detailMainImage"
                        src="/App/Public/Uploads/<?= $e($mainImage) ?>"
                        alt="<?= $e($product['nama_produk']) ?> - Foto 1"
                        data-index="0"
                    >
                <?php else: ?>
                    <div class="detail-no-photo">Belum ada foto</div>
                <?php endif; ?>

                <?php if ($imageCount > 1): ?>
                    <button type="button" class="gallery-arrow prev" id="galleryPrev" aria-label="Foto sebelumnya">&#10094;</button>
                    <button type="button" class="gallery-arrow next" id="galleryNext" aria-label="Foto berikutnya">&#10095;</button>
                    <span class="gallery-counter" id="galleryCounter">1 / <?= $imageCount ?></span>
                <?php endif; ?>

                <?php if ($imageCount > 0): ?>
                    <button type="button" class="gallery-zoom-btn" id="galleryZoomBtn" aria-label="Perbesar foto" title="Perbesar foto">
                        <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                    </button>
                <?php endif; ?>
            </div>

            <?php if ($imageCount > 1): ?>
                <div class="detail-thumbs" id="detailThumbs" role="tablist" aria-label="Pilih foto produk">
                    <?php foreach ($detailImages as $idx => $imgFile): ?>
                        <?php
                            $thumbUrl = '/App/Public/Uploads/' . $e($imgFile);
                            $webpName = pathinfo($imgFile, PATHINFO_FILENAME) . '.webp';
                            $hasWebp = $webpName !== '.webp' && is_file(APP_ROOT . '/App/Public/Uploads/' . $webpName);
                            $displayUrl = $hasWebp ? '/App/Public/Uploads/' . $e($webpName) : $thumbUrl;
                        ?>
                        <button
                            type="button"
                            class="detail-thumb<?= $idx === 0 ? ' is-active' : '' ?>"
                            data-index="<?= (int) $idx ?>"
                            data-src="<?= $thumbUrl ?>"
                            data-alt="<?= $e($product['nama_produk']) ?> - Foto <?= (int) ($idx + 1) ?>"
                            aria-label="Tampilkan foto <?= (int) ($idx + 1) ?>"
                            aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                        >
                            <img src="<?= $displayUrl ?>" alt="Thumbnail <?= (int) ($idx + 1) ?>" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="detail-info">

            <h1><?= $e($product['nama_produk']) ?></h1>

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
                <tr><th>Kategori</th><td><?= $e($produkKategori) ?></td></tr>
                <tr><th>Merek</th><td><?= $e($product['merek']) ?></td></tr>
                <tr><th>Kondisi</th><td><?= $e($product['kondisi']) ?></td></tr>
                <tr><th>Warna</th><td><?= $e($product['warna'] ?: '-') ?></td></tr>
                <?php if (product_ram_label($product) !== ''): ?>
                    <tr><th>RAM</th><td><?= $e(product_ram_label($product)) ?></td></tr>
                <?php endif; ?>
                <tr><th>Memori Internal</th><td><?= $e($product['memori_internal']) ?></td></tr>
                <?php if ($produkKategori === 'iPhone' && !empty($product['battery_health'])): ?>
                    <tr><th>Battery Health</th><td><?= (int) $product['battery_health'] ?>%</td></tr>
                <?php endif; ?>
                <?php if ($produkKategori === 'iPhone' && !empty($product['garansi'])): ?>
                    <tr><th>Garansi</th><td><?= $e($product['garansi']) ?></td></tr>
                <?php endif; ?>
            </table>

            <?php if (!empty($product['deskripsi'])): ?>
                <h3>Deskripsi</h3>
                <p><?= nl2br($e($product['deskripsi'])) ?></p>
            <?php endif; ?>

            <?php if ((int) $product['stok'] > 0): ?>
                <a class="order-button"
                   href="index.php?action=buat-pesanan&id=<?= (int) $product['id'] ?>">
                    Buat Pesanan
                </a>
            <?php else: ?>
                <span class="order-button disabled">Stok Habis</span>
            <?php endif; ?>

            <div class="detail-feature-actions" data-product-id="<?= (int) $product['id'] ?>" data-product="<?= $e(json_encode(array_diff_key($product, ['harga_modal' => true]), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)) ?>">
                <?php $detailWished = in_array((int) $product['id'], hibrizi_keranjang_ids(), true); ?>
                <button type="button" class="feature-action js-keranjang<?= $detailWished ? ' is-active' : '' ?>" data-label aria-pressed="<?= $detailWished ? 'true' : 'false' ?>"><i class="bi <?= $detailWished ? 'bi-cart-check-fill' : 'bi-cart-plus' ?>" aria-hidden="true"></i> <?= $detailWished ? 'Ada di Keranjang' : 'Tambah ke Keranjang' ?></button>
                <a class="feature-action detail-wa-link" href="<?= $e(hibrizi_whatsapp_url($waMessage, $produkKategori)) ?>" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>Admin <?= $e($produkKategori) ?>
                </a>
            </div>

            <a class="back-link" href="index.php?action=beranda">&larr; Kembali ke Beranda</a>

        </div>

    </div>

    <!-- LIGHTBOX PERBESAR FOTO -->
    <div class="gallery-lightbox" id="galleryLightbox" hidden role="dialog" aria-modal="true" aria-label="Pratinjau foto produk">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup">&times;</button>
        <?php if ($imageCount > 1): ?>
            <button type="button" class="lightbox-nav prev" id="lightboxPrev" aria-label="Foto sebelumnya">&#10094;</button>
            <button type="button" class="lightbox-nav next" id="lightboxNext" aria-label="Foto berikutnya">&#10095;</button>
        <?php endif; ?>
        <img id="lightboxImg" alt="<?= $e($product['nama_produk']) ?>">
        <?php if ($imageCount > 1): ?>
            <span class="lightbox-counter" id="lightboxCounter">1 / <?= $imageCount ?></span>
        <?php endif; ?>
    </div>

    <?php if (!empty($recommendedProducts)): ?>
        <section class="recommended-section">
            <div class="recommended-heading"><span>REKOMENDASI</span></div>
            <div class="product-container">
                <?php foreach ($recommendedProducts as $product): ?>
                    <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <script>
    (function () {
        var mainImg = document.getElementById('detailMainImage');
        if (!mainImg) return;

        var thumbBtns = Array.from(document.querySelectorAll('#detailThumbs .detail-thumb'));
        var slides = thumbBtns.length > 0
            ? thumbBtns.map(function (b) { return { src: b.dataset.src, alt: b.dataset.alt }; })
            : [{ src: mainImg.src, alt: mainImg.alt }];

        var current = 0;
        var counter = document.getElementById('galleryCounter');
        var lightbox = document.getElementById('galleryLightbox');
        var lightboxImg = document.getElementById('lightboxImg');
        var lightboxCounter = document.getElementById('lightboxCounter');

        function setSlide(index) {
            current = (index + slides.length) % slides.length;
            mainImg.src = slides[current].src;
            mainImg.alt = slides[current].alt;
            mainImg.dataset.index = String(current);
            if (counter) counter.textContent = (current + 1) + ' / ' + slides.length;
            if (lightbox && !lightbox.hidden) {
                lightboxImg.src = slides[current].src;
                lightboxImg.alt = slides[current].alt;
                if (lightboxCounter) lightboxCounter.textContent = (current + 1) + ' / ' + slides.length;
            }
            thumbBtns.forEach(function (btn, idx) {
                var active = idx === current;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                if (active && btn.scrollIntoView) {
                    btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            });
        }

        function openLightbox() {
            if (!lightbox) return;
            lightboxImg.src = slides[current].src;
            lightboxImg.alt = slides[current].alt;
            if (lightboxCounter) lightboxCounter.textContent = (current + 1) + ' / ' + slides.length;
            lightbox.hidden = false;
        }

        function closeLightbox() {
            if (!lightbox) return;
            lightbox.hidden = true;
        }

        thumbBtns.forEach(function (btn, idx) {
            btn.addEventListener('click', function () { setSlide(idx); });
        });

        var prevBtn = document.getElementById('galleryPrev');
        var nextBtn = document.getElementById('galleryNext');
        var zoomBtn = document.getElementById('galleryZoomBtn');
        var lbPrev = document.getElementById('lightboxPrev');
        var lbNext = document.getElementById('lightboxNext');
        var lbClose = document.getElementById('lightboxClose');

        if (prevBtn) prevBtn.addEventListener('click', function () { setSlide(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { setSlide(current + 1); });
        if (zoomBtn) zoomBtn.addEventListener('click', openLightbox);
        mainImg.addEventListener('click', openLightbox);

        if (lbPrev) lbPrev.addEventListener('click', function () { setSlide(current - 1); });
        if (lbNext) lbNext.addEventListener('click', function () { setSlide(current + 1); });
        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        if (lightbox) {
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && lightbox && !lightbox.hidden) {
                closeLightbox();
            } else if (slides.length > 1) {
                if (e.key === 'ArrowLeft') setSlide(current - 1);
                if (e.key === 'ArrowRight') setSlide(current + 1);
            }
        });

        // Gestur geser (swipe) pada layar sentuh
        var startX = null;
        mainImg.addEventListener('touchstart', function (e) {
            if (e.touches && e.touches.length === 1) startX = e.touches[0].clientX;
        }, { passive: true });
        mainImg.addEventListener('touchend', function (e) {
            if (startX === null || !e.changedTouches || slides.length <= 1) return;
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) setSlide(dx < 0 ? current + 1 : current - 1);
            startX = null;
        }, { passive: true });
    })();
    </script>

    <?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
