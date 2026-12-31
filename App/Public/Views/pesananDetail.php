<?php
/**
 * Detail & pelacakan status satu pesanan milik pelanggan.
 * Variabel dari ViewController::orderDetail(): $order, $statusLabels
 */
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$status = (string) $order['status'];
$label = $statusLabels[$status] ?? ucfirst($status);
$cancelled = $status === 'dibatalkan';

$flow = [
    'menunggu' => ['Pesanan dibuat', 'Pesanan Anda sudah kami terima dan menunggu konfirmasi admin.'],
    'diproses' => ['Diproses', 'Pesanan dikonfirmasi dan sedang disiapkan.'],
    'dikirim' => ['Dikirim', 'Pesanan sedang dalam pengiriman ke alamat Anda.'],
    'selesai' => ['Selesai', 'Pesanan sudah diterima. Terima kasih sudah berbelanja!'],
];
$keys = array_keys($flow);
$currentIndex = array_search($status, $keys, true);

$statusNote = [
    'menunggu' => 'Admin akan menghubungi Anda lewat nomor HP/WhatsApp untuk konfirmasi dan pembayaran.',
    'diproses' => 'Pesanan sedang disiapkan oleh toko.',
    'dikirim' => 'Pesanan dalam perjalanan. Pastikan nomor HP Anda aktif.',
    'selesai' => 'Pesanan telah selesai.',
    'dibatalkan' => 'Pesanan ini dibatalkan. Hubungi toko jika Anda merasa ini tidak sesuai.',
][$status] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan </title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/profile.css?v=1">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<main class="prf-page prf-narrow">

    <a class="prf-back" href="index.php?action=profil&amp;tab=pesanan">&larr; Kembali ke Pesanan Saya</a>

    <section class="prf-card">
        <div class="prf-detail-head">
            <div>
                <span class="prf-muted">No. Pesanan</span>
                <h1>#<?= str_pad((string) (int) $order['id'], 5, '0', STR_PAD_LEFT) ?></h1>
                <span class="prf-muted"><?= $e(date('d M Y, H:i', strtotime($order['created_at']))) ?></span>
            </div>
            <span class="prf-badge st-<?= $e($status) ?>"><?= $e($label) ?></span>
        </div>

        <?php if ($cancelled): ?>
            <div class="prf-cancelled">Pesanan dibatalkan</div>
        <?php else: ?>
            <ol class="prf-track">
                <?php foreach ($flow as $key => $info): ?>
                    <?php
                    $i = array_search($key, $keys, true);
                    $state = $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : 'todo');
                    ?>
                    <li class="<?= $state ?>">
                        <span class="dot"><?= $state === 'done' ? '&#10003;' : $i + 1 ?></span>
                        <div>
                            <strong><?= $e($info[0]) ?></strong>
                            <?php if ($state === 'current'): ?>
                                <p><?= $e($info[1]) ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>

        <?php if ($statusNote !== ''): ?>
            <div class="prf-note"><?= $e($statusNote) ?></div>
        <?php endif; ?>
    </section>

    <section class="prf-card">
        <h2>Produk</h2>
        <div class="prf-order static">
            <?php if (!empty($order['foto'])): ?>
                <img src="/App/Public/Uploads/<?= $e($order['foto']) ?>" alt="">
            <?php else: ?>
                <div class="prf-noimg">No Image</div>
            <?php endif; ?>
            <div class="prf-order-body">
                <strong><?= $e($order['nama_produk']) ?></strong>
                <div class="prf-order-meta">1 unit</div>
                <div class="prf-order-price">Rp <?= number_format((float) $order['harga'], 0, ',', '.') ?></div>
            </div>
        </div>
    </section>

    <section class="prf-card">
        <h2>Pembayaran</h2>
        <dl class="prf-info">
            <dt>Metode</dt>
            <dd><?= $e($order['metode_pembayaran'] ?? 'COD') ?></dd>
            <?php if (($order['metode_pembayaran'] ?? 'COD') === 'Transfer' && !empty($order['bank_tujuan'])): ?>
                <dt>Bank tujuan</dt>
                <dd><?= $e($order['bank_tujuan']) ?></dd>
            <?php endif; ?>
            <?php if (($order['metode_pembayaran'] ?? 'COD') === 'Transfer' && !empty($order['bukti_pembayaran'])): ?>
                <dt>Bukti transfer</dt>
                <dd>
                    <a href="index.php?action=bukti-pembayaran&amp;id=<?= (int) $order['id'] ?>" target="_blank" rel="noopener">
                        <img src="index.php?action=bukti-pembayaran&amp;id=<?= (int) $order['id'] ?>"
                             alt="Bukti pembayaran" style="max-width:180px;max-height:180px;border:1px solid #e8edf4;border-radius:8px;display:block">
                    </a>
                </dd>
            <?php endif; ?>
        </dl>
    </section>

    <section class="prf-card">
        <h2>Pengiriman</h2>
        <dl class="prf-info">
            <dt>Penerima</dt>
            <dd><?= $e($order['nama_penerima']) ?></dd>
            <dt>Nomor HP</dt>
            <dd><?= $e($order['no_hp']) ?></dd>
            <dt>Alamat</dt>
            <dd><?= nl2br($e($order['alamat'])) ?></dd>
        </dl>
    </section>

</main>

<?php $waKategori = $order['kategori'] ?? null; ?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
