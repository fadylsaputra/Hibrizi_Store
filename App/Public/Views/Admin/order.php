<?php
$adminTitle = 'Kelola Orderan';
$adminExtraCss = ['/App/Public/CSS/pages/admin-order.css?v=2'];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">
            Menu Admin
        </div>

        <nav class="sidebar-menu">

            <a href="index.php?action=dashboard">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                Dashboard
            </a>

            <a href="index.php?action=products-admin">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                Kelola Produk
            </a>

            <a href="index.php?action=banners">
                <i class="bi bi-images" aria-hidden="true"></i>
                Kelola Banner
            </a>

            <a href="index.php?action=testimonials">
                <i class="bi bi-heart" aria-hidden="true"></i> Kelola Testimoni
            </a>

            <a href="index.php?action=orders-admin" class="active">
                <i class="bi bi-receipt" aria-hidden="true"></i>
                Kelola Orderan
            </a>

            <a href="index.php?action=laporan-penjualan">
                <i class="bi bi-graph-up" aria-hidden="true"></i>
                Laporan Penjualan
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <div class="sidebar-heading">
            Pintasan
        </div>

        <nav class="sidebar-menu">

            <a href="index.php?action=create-product">
                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                Tambah Produk
            </a>

            <a href="index.php?action=create-banner">
                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                Tambah Banner
            </a>

        </nav>

    </aside>

    <main class="admin-main">
        


<div class="order-container">

    <h2>Kelola Orderan</h2>
    <p class="order-description">
        Lihat dan kelola seluruh pesanan pelanggan.
    </p>

<?php if ($waitingOrders > 0): ?>
    <div class="order-alert" role="alert">
        <span class="order-alert-icon">!</span>
        <div>
            <strong><?= (int) $waitingOrders ?> pesanan menunggu konfirmasi</strong>
            <span>Pesanan terbaru ditampilkan paling atas. Ubah statusnya agar pelanggan tahu pesanannya diproses.</span>
        </div>
        <?php if ($statusFilter !== 'menunggu'): ?>
            <a href="index.php?action=orders-admin&amp;status=menunggu">Lihat yang menunggu</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="order-filters">
    <?php
    $filterTabs = ['' => 'Semua', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
    foreach ($filterTabs as $key => $label):
        $count = $key === '' ? $totalOrders : $statusCount[$key];
    ?>
        <a href="index.php?action=orders-admin<?= $key !== '' ? '&amp;status=' . $key : '' ?>"
           class="<?= $statusFilter === $key ? 'active' : '' ?> <?= $key === 'menunggu' && $count > 0 ? 'has-alert' : '' ?>">
            <?= $label ?> <span><?= (int) $count ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="order-summary">

    <div class="summary-card total">
        <p>Total Pesanan</p>
        <h3><?= $totalOrders ?></h3>
    </div>

    <div class="summary-card waiting">
        <p>Menunggu</p>
        <h3><?= $waitingOrders ?></h3>
    </div>

    <div class="summary-card processing">
        <p>Diproses</p>
        <h3><?= $processingOrders ?></h3>
    </div>

    <div class="summary-card completed">
        <p>Selesai</p>
        <h3><?= $completedOrders ?></h3>
    </div>

</div>

    <div class="order-table-wrapper">

        <?php if (empty($orders)): ?>

            <div class="empty-order">
                <?= $statusFilter !== '' ? 'Tidak ada pesanan dengan status ini.' : 'Belum ada pesanan masuk.' ?>
            </div>

        <?php else: ?>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Penerima</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $order): ?>

                        <tr class="<?= $order['status'] === 'menunggu' ? 'row-waiting' : '' ?>">
                            <td data-label="ID" class="cell-id">#<?= (int) $order['id'] ?></td>

                            <td data-label="Produk" class="cell-title">
    <div class="order-product">
        <?php if (!empty($order['foto'])): ?>
            <img
                src="/App/Public/Uploads/<?= htmlspecialchars($order['foto']) ?>"
                alt="Foto produk"
            >
        <?php else: ?>
            <div class="no-product-image">No Image</div>
        <?php endif; ?>

        <span>
            <?= htmlspecialchars($order['nama_produk'] ?? 'Produk tidak tersedia') ?>
        </span>
    </div>
</td>

                            <td data-label="Penerima">
    <div class="customer-info">
        <strong>
            <?= htmlspecialchars($order['nama_penerima']) ?>
        </strong>
        <small>
            ID Pesanan #<?= (int) $order['id'] ?>
        </small>
    </div>
</td>

<td data-label="No. HP">
    <span class="customer-phone">
        <?= htmlspecialchars($order['no_hp']) ?>
    </span>
</td>

<td data-label="Alamat">
    <div class="customer-address">
        <?= htmlspecialchars($order['alamat']) ?>
    </div>
</td>

                            <td data-label="Total">
                                Rp <?= number_format((float) $order['harga'], 0, ',', '.') ?>
                            </td>

                            <td data-label="Pembayaran">
                                <?php $metode = $order['metode_pembayaran'] ?? 'COD'; ?>
                                <span class="pay-badge pay-<?= strtolower($metode) ?>"><?= htmlspecialchars($metode) ?></span>
                                <?php if ($metode === 'Transfer' && !empty($order['bank_tujuan'])): ?>
                                    <small style="display:block;margin-top:4px;color:#334155;font-weight:600;">via <?= htmlspecialchars($order['bank_tujuan']) ?></small>
                                <?php endif; ?>
                                <?php if ($metode === 'Transfer'): ?>
                                    <?php if (!empty($order['bukti_pembayaran'])): ?>
                                        <button type="button" class="proof-btn"
                                                data-proof="index.php?action=bukti-pembayaran&amp;id=<?= (int) $order['id'] ?>"
                                                data-title="Bukti pembayaran #<?= (int) $order['id'] ?> - <?= htmlspecialchars($order['nama_penerima']) ?>">
                                            Lihat Bukti
                                        </button>
                                    <?php else: ?>
                                        <small class="proof-missing">Bukti belum ada</small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>

                            <td data-label="Status">
                                <span class="order-status status-<?= htmlspecialchars($order['status']) ?>">
                                <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </td>

                            <td data-label="Waktu">
                                <?= htmlspecialchars($order['created_at']) ?>
                            </td>

                            <td data-label="Aksi" class="cell-actions">
                                <form
                                    action="index.php?action=update-order-status"
                                    method="POST"
                                    class="status-form"
                                >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $order['id'] ?>"
                                    >

                                    <select name="status" required>
                                        <?php
                                        $statusList = [
                                            'menunggu',
                                            'diproses',
                                            'dikirim',
                                            'selesai',
                                            'dibatalkan'
                                        ];
                                        ?>

                                        <?php foreach ($statusList as $status): ?>
                                            <option
                                                value="<?= $status ?>"
                                                <?= $order['status'] === $status ? 'selected' : '' ?>
                                            >
                                                <?= ucfirst($status) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    </div>

    </main>
</div>

<!-- MODAL BUKTI PEMBAYARAN -->
<div class="proof-modal" id="proofModal" hidden>
    <div class="proof-modal-box" role="dialog" aria-modal="true" aria-labelledby="proofModalTitle">
        <div class="proof-modal-head">
            <strong id="proofModalTitle">Bukti pembayaran</strong>
            <button type="button" class="proof-modal-close" id="proofModalClose" aria-label="Tutup">&times;</button>
        </div>
        <div class="proof-modal-body">
            <img id="proofModalImg" alt="Bukti pembayaran">
        </div>
        <a class="proof-modal-open" id="proofModalOpen" href="#" target="_blank" rel="noopener">Buka ukuran penuh</a>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('proofModal');
    var img = document.getElementById('proofModalImg');
    var title = document.getElementById('proofModalTitle');
    var open = document.getElementById('proofModalOpen');

    function close() { modal.hidden = true; img.removeAttribute('src'); }

    document.querySelectorAll('.proof-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            img.src = btn.dataset.proof;
            open.href = btn.dataset.proof;
            title.textContent = btn.dataset.title;
            modal.hidden = false;
        });
    });

    document.getElementById('proofModalClose').addEventListener('click', close);
    modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
})();
</script>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
