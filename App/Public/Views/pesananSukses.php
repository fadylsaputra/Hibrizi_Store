<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Hibrizi Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/order.css?v=2">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="ord-page">

    <div class="ord-steps" style="justify-content:center">
        <div class="ord-step done"><span class="ord-step-num">&#10003;</span> Pilih Produk</div>
        <span class="ord-step-line"></span>
        <div class="ord-step done"><span class="ord-step-num">&#10003;</span> Data Pemesan</div>
        <span class="ord-step-line"></span>
        <div class="ord-step active"><span class="ord-step-num">3</span> Selesai</div>
    </div>

    <div class="ord-success-head">
        <div class="ord-check">&#10003;</div>
        <h1>Pesanan Berhasil Dibuat</h1>
        <?php if (($order['metode_pembayaran'] ?? 'COD') === 'Transfer'): ?>
            <p>Terima kasih! Bukti pembayaran Anda sudah kami terima dan akan diperiksa admin sebelum pesanan dikonfirmasi.</p>
        <?php else: ?>
            <p>Terima kasih! Kami akan menghubungi Anda melalui nomor HP untuk konfirmasi. Pembayaran dilakukan di tempat (COD).</p>
        <?php endif; ?>
    </div>

    <div class="ord-narrow">

        <div class="ord-card">

            <div class="ord-meta">
                <div class="ord-meta-id">
                    No. Pesanan
                    <strong>#<?= str_pad((string) (int) $order['id'], 5, '0', STR_PAD_LEFT) ?></strong>
                </div>
                <span class="ord-status">Menunggu konfirmasi</span>
            </div>

            <div class="ord-product">
                <img src="/App/Public/Uploads/<?= htmlspecialchars($order['foto']) ?>"
                     alt="<?= htmlspecialchars($order['nama_produk']) ?>">
                <div>
                    <div class="ord-product-name"><?= htmlspecialchars($order['nama_produk']) ?></div>
                    <div class="ord-chips"><span class="ord-chip">1 unit</span></div>
                </div>
            </div>

            <div class="ord-rows">
                <div class="ord-row">
                    <span>Tanggal pesanan</span>
                    <span><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
                </div>
                <div class="ord-row">
                    <span>Metode pembayaran</span>
                    <span>
                        <span class="ord-pay-badge">
                            <?= htmlspecialchars($order['metode_pembayaran'] ?? 'COD') ?>
                            <?php if (!empty($order['bank_tujuan']) && ($order['metode_pembayaran'] ?? '') === 'Transfer'): ?>
                                &bull; <?= htmlspecialchars($order['bank_tujuan']) ?>
                            <?php endif; ?>
                        </span>
                    </span>
                </div>
                <div class="ord-row total">
                    <span>Total</span>
                    <span>Rp <?= number_format($order['harga'], 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

        <div class="ord-card">
            <div class="ord-card-title">Data Pemesan</div>
            <dl class="ord-info">
                <dt>Nama</dt>
                <dd><?= htmlspecialchars($order['nama_penerima']) ?></dd>
                <dt>Nomor HP</dt>
                <dd><?= htmlspecialchars($order['no_hp']) ?></dd>
                <dt>Alamat</dt>
                <dd><?= nl2br(htmlspecialchars($order['alamat'])) ?></dd>
            </dl>
        </div>

        <div class="ord-actions">
            <a class="ord-btn" href="index.php?action=pesanan-detail&id=<?= (int) $order['id'] ?>">Lacak Pesanan</a>
            <a class="ord-btn secondary" href="index.php?action=profil&tab=pesanan">Semua Pesanan Saya</a>
            <a class="ord-btn secondary" href="index.php?action=beranda">Beranda</a>
        </div>

    </div>
</div>

<?php $waKategori = $order['kategori'] ?? null; ?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
