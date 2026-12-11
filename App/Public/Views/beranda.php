
<!DOCTYPE html>
<html lang="id">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog HP - Hibrizi Store</title>

    <link rel="stylesheet" href="/App/Public/CSS/beranda.css?v=2">
</head>

<body>



    <!-- NAVBAR -->
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>   

<?php if (!empty($pageLoadError)): ?>
    <div class="catalog-section-empty" role="status">
        Data produk sedang sulit dimuat. Silakan muat ulang beberapa saat lagi.
    </div>
<?php endif; ?>


    
<!-- BANNER SLIDER -->
<?php if (!empty($banners)): ?>

    <div class="banner-slider">

        <div class="banner-track" id="bannerTrack">

            <?php foreach ($banners as $bannerIndex => $banner): ?>

                <div class="banner-slide">

                    <div class="banner-card">

                        <div class="banner-content">

                            <span class="banner-label">
                                <?= htmlspecialchars($banner['jenis']) ?>
                            </span>

                            <h2>
                                <?= htmlspecialchars($banner['judul']) ?>
                            </h2>

                            <p>
                                <?= htmlspecialchars($banner['deskripsi'] ?? '') ?>
                            </p>

                            <?php if (!empty($banner['link'])): ?>
                                <a href="<?= htmlspecialchars($banner['link']) ?>"
                                   class="banner-button">
                                    Lihat Produk
                                </a>
                            <?php endif; ?>

                        </div>

                        <div class="banner-image">
                            <?php
                                $bannerFile = basename((string) ($banner['gambar'] ?? ''));
                                $bannerWebp = pathinfo($bannerFile, PATHINFO_FILENAME) . '.webp';
                                $bannerWebpExists = $bannerWebp !== '.webp'
                                    && is_file(APP_ROOT . '/App/Public/Uploads/Banner/' . $bannerWebp);
                            ?>
                            <picture>
                                <?php if ($bannerWebpExists): ?>
                                    <source type="image/webp" srcset="/App/Public/Uploads/Banner/<?= htmlspecialchars($bannerWebp, ENT_QUOTES, 'UTF-8') ?>">
                                <?php endif; ?>
                                <img
                                    src="/App/Public/Uploads/Banner/<?= htmlspecialchars($bannerFile, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($banner['judul'] ?? 'Banner Hibrizi Store', ENT_QUOTES, 'UTF-8') ?>"
                                    width="1200" height="590"
                                    loading="<?= (int) ($bannerIndex ?? 0) === 0 ? 'eager' : 'lazy' ?>"
                                    decoding="async"
                                    fetchpriority="<?= (int) ($bannerIndex ?? 0) === 0 ? 'high' : 'low' ?>"
                                >
                            </picture>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if (count($banners) > 1): ?>

            <button type="button" class="banner-arrow prev"
                    onclick="changeBanner(-1)">&#10094;</button>

            <button type="button" class="banner-arrow next"
                    onclick="changeBanner(1)">&#10095;</button>

            <div class="banner-dots" id="bannerDots"></div>

        <?php endif; ?>

    </div>

<?php endif; ?>



    <!-- CATALOG HEADER -->
    <div class="catalog-header">

        <h1>Temukan Smartphone Pilihanmu</h1>

        <p>
            Pilihan smartphone berkualitas dengan harga terbaik.
        </p>

    </div>


    <!-- FILTER PRODUK BERANDA -->
    <form class="filter-panel" id="filterPanel" method="GET" action="index.php" hidden>
        <input type="hidden" name="action" value="beranda">
        <input
            type="hidden"
            name="q"
            value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="filter-groups">
            <?php
            $filterLabels = [
                'merek' => 'Merek',
                'kondisi' => 'Kondisi',
                'ram' => 'RAM',
                'memori_internal' => 'Storage / Memori'
            ];

            foreach ($filterOptions as $field => $options):
                if (empty($options)) {
                    continue;
                }
            ?>
                <div class="filter-group">
                    <h3><?= htmlspecialchars($filterLabels[$field] ?? $field) ?></h3>

                    <?php foreach ($options as $option): ?>
                        <label class="filter-option">
                            <input
                                type="checkbox"
                                name="<?= htmlspecialchars($field, ENT_QUOTES, 'UTF-8') ?>[]"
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
            <button type="submit">Terapkan Filter</button>
            <a href="index.php?action=beranda">Reset</a>
        </div>
    </form>

    <!-- KATALOG PRODUK -->
    <section class="catalog-unsaved-section" aria-labelledby="catalogProductsTitle">
        
        <div class="product-container">
            <?php foreach ($products as $product): ?>
                <?php require APP_ROOT . '/App/Public/Views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products) && empty($pageLoadError)): ?>
            <p class="catalog-section-empty">Belum ada produk.</p>
        <?php endif; ?>
    </section>

    <section class="trust-section">
        <div class="trust-heading"><span>KENAPA HIBRIZI STORE?</span><h2>Belanja HP dengan informasi yang jelas</h2><p>Periksa detail produk sebelum menentukan pilihan.</p></div>
        <div class="trust-grid">
            <article class="trust-card"><span class="trust-icon">✓</span><h3>Informasi Produk</h3><p>Spesifikasi, kondisi, dan stok ditampilkan berdasarkan data katalog.</p></article>
            <article class="trust-card"><span class="trust-icon">▣</span><h3>Informasi Garansi</h3><p>Keterangan garansi dapat dilihat pada detail masing-masing produk.</p></article>
            <article class="trust-card"><span class="trust-icon">↩</span><h3>Pengembalian Produk</h3><p>Konfirmasi ketentuan pengembalian kepada pihak toko sebelum melakukan pemesanan.</p></article>
        </div>
        <div class="testimonial-placeholder">
            <h3>Testimoni Pelanggan</h3>
            <p>Pengalaman pelanggan yang telah berbelanja di Hibrizi Store.</p>
            <?php if (!empty($testimonials)): ?>
                <div class="testimonial-public-grid">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <article class="testimonial-public-card">
                            <?php
                                $testimonialFile = basename((string) ($testimonial['foto'] ?? ''));
                                $testimonialWebp = pathinfo($testimonialFile, PATHINFO_FILENAME) . '.webp';
                                $testimonialWebpExists = $testimonialWebp !== '.webp'
                                    && is_file(APP_ROOT . '/App/Public/Uploads/Testimoni/' . $testimonialWebp);
                            ?>
                            <picture>
                                <?php if ($testimonialWebpExists): ?>
                                    <source type="image/webp" srcset="/App/Public/Uploads/Testimoni/<?= htmlspecialchars($testimonialWebp, ENT_QUOTES, 'UTF-8') ?>">
                                <?php endif; ?>
                                <img src="/App/Public/Uploads/Testimoni/<?= htmlspecialchars($testimonialFile, ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($testimonial['nama_pelanggan'] ?? 'Pelanggan Hibrizi Store', ENT_QUOTES, 'UTF-8') ?> bersama HP yang dibeli"
                                     width="600" height="800" loading="lazy" decoding="async">
                            </picture>
                            <div class="testimonial-public-content">
                                <h4><?= htmlspecialchars($testimonial['nama_pelanggan']) ?></h4>
                                <p><?= htmlspecialchars($testimonial['ulasan']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?><p class="testimonial-empty-public">Belum ada testimoni pelanggan yang ditampilkan.</p><?php endif; ?>
        </div>
    </section>

    <!-- FOOTER -->
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>


    <!-- JAVASCRIPT BANNER SLIDER -->
    <script>
        (() => {
            const bannerTrack = document.getElementById('bannerTrack');
            const bannerDots = document.getElementById('bannerDots');

            if (!bannerTrack) return;

            const slides = Array.from(
                bannerTrack.querySelectorAll('.banner-slide')
            );
            const totalSlides = slides.length;

            if (totalSlides === 0) return;

            let currentBanner = 0;
            let bannerInterval = null;

            const dots = [];

            function showBanner(index) {
                currentBanner = (index + totalSlides) % totalSlides;

                bannerTrack.style.transform = `translateX(-${currentBanner * 100}%)`;

                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === currentBanner;
                    dot.classList.toggle('active', isActive);
                    dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                });
            }

            function stopBannerInterval() {
                if (bannerInterval !== null) {
                    clearInterval(bannerInterval);
                    bannerInterval = null;
                }
            }

            function startBannerInterval() {
                stopBannerInterval();

                if (totalSlides > 1) {
                    bannerInterval = setInterval(() => {
                        showBanner(currentBanner + 1);
                    }, 5000);
                }
            }

            function changeBanner(direction) {
                showBanner(currentBanner + direction);
                startBannerInterval();
            }

            window.changeBanner = changeBanner;

            // Buat indikator sesuai jumlah banner dari database, tanpa batas jumlah.
            if (bannerDots && totalSlides > 1) {
                slides.forEach((slide, index) => {
                    const dot = document.createElement('button');

                    dot.type = 'button';
                    dot.className = 'banner-dot';
                    dot.setAttribute('aria-label', `Tampilkan banner ${index + 1}`);
                    dot.addEventListener('click', () => {
                        showBanner(index);
                        startBannerInterval();
                    });

                    bannerDots.appendChild(dot);
                    dots.push(dot);
                });
            }

            // Sembunyikan navigasi jika hanya ada satu banner.
            if (totalSlides <= 1) {
                document.querySelectorAll('.banner-arrow, #bannerDots').forEach((element) => {
                    element.hidden = true;
                });
            }

            showBanner(0);
            startBannerInterval();
        })();
    </script>

</body>
</html>

