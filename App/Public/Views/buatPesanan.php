<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Hibrizi Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/order.css">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="ord-page">

    <h1 class="ord-title">Buat Pesanan</h1>
    <p class="ord-subtitle">Lengkapi data berikut agar pesanan Anda dapat kami proses.</p>

    <div class="ord-steps">
        <div class="ord-step done"><span class="ord-step-num">&#10003;</span> Pilih Produk</div>
        <span class="ord-step-line"></span>
        <div class="ord-step active"><span class="ord-step-num">2</span> Data Pemesan</div>
        <span class="ord-step-line"></span>
        <div class="ord-step"><span class="ord-step-num">3</span> Selesai</div>
    </div>

    <div class="ord-layout">

        <!-- FORM -->
        <div class="ord-card">
            <div class="ord-card-title">Data Pemesan</div>

            <?php if ($error !== ''): ?>
                <div class="ord-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="index.php?action=simpan-pesanan" method="POST">

                <input type="hidden" name="order_token" value="<?= htmlspecialchars($_SESSION['order_token']) ?>">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <div class="ord-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" maxlength="50" required
                           placeholder="Nama penerima"
                           value="<?= htmlspecialchars($old['nama']) ?>">
                </div>

                <div class="ord-field">
                    <label for="no_hp">Nomor HP</label>
                    <input type="tel" id="no_hp" name="no_hp" maxlength="20" required
                           placeholder="081234567890"
                           value="<?= htmlspecialchars($old['no_hp']) ?>">
                    <div class="ord-hint">Gunakan nomor aktif (WhatsApp) untuk konfirmasi pesanan.</div>
                </div>

                <div class="ord-field">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" maxlength="500" required
                              placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos"><?= htmlspecialchars($old['alamat']) ?></textarea>
                </div>

                <button type="submit" class="ord-btn">Kirim Pesanan</button>
            </form>

            <a class="ord-back" href="index.php?action=detail-produk&id=<?= (int) $product['id'] ?>">&larr; Kembali ke detail produk</a>
        </div>

        <!-- RINGKASAN -->
        <div class="ord-card ord-sticky">
            <div class="ord-card-title">Ringkasan Pesanan</div>

            <div class="ord-product">
                <img src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                     alt="<?= htmlspecialchars($product['nama_produk']) ?>">
                <div>
                    <div class="ord-product-name"><?= htmlspecialchars($product['nama_produk']) ?></div>
                    <div class="ord-chips">
                        <?php foreach (['kondisi', 'ram', 'memori_internal', 'warna'] as $f): ?>
                            <?php if (!empty($product[$f])): ?>
                                <span class="ord-chip"><?= htmlspecialchars($product[$f]) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="ord-rows">
                <div class="ord-row">
                    <span>Jumlah</span>
                    <span>1 unit</span>
                </div>
                <div class="ord-row">
                    <span>Harga</span>
                    <span>Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
                </div>
                <div class="ord-row total">
                    <span>Total</span>
                    <span>Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="ord-note">
                Pembayaran dan pengiriman akan dikonfirmasi oleh admin melalui nomor HP Anda.
            </div>
        </div>

    </div>
</div>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
