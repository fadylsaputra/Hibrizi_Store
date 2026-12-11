<?php
$adminTitle = 'Kelola Orderan';
$adminExtraCss = ['/App/Public/CSS/pages/admin-order.css'];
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
                <span>▦</span>
                Dashboard
            </a>

            <a href="index.php?action=products-admin">
                <span>▣</span>
                Kelola Produk
            </a>

            <a href="index.php?action=banners">
                <span>▧</span>
                Kelola Banner
            </a>

            <a href="index.php?action=testimonials">
                <span>♡</span> Kelola Testimoni
            </a>

            <a href="index.php?action=orders-admin" class="active">
                <span>▤</span>
                Kelola Orderan
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <div class="sidebar-heading">
            Pintasan
        </div>

        <nav class="sidebar-menu">

            <a href="index.php?action=create-product">
                <span>＋</span>
                Tambah Produk
            </a>

            <a href="index.php?action=create-banner">
                <span>＋</span>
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
                Belum ada pesanan masuk.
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
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $order): ?>

                        <tr>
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

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
