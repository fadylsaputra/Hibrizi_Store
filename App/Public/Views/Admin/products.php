<?php
$adminTitle = 'Kelola Produk';
$adminExtraCss = [];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">Menu Admin</div>

        <nav class="sidebar-menu">

            <a href="index.php?action=dashboard">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                Dashboard
            </a>

            <a href="index.php?action=products-admin" class="active">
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

            <a href="index.php?action=orders-admin">
                <i class="bi bi-receipt" aria-hidden="true"></i>
                Kelola Orderan
            </a>

            <a href="index.php?action=laporan-penjualan">
                <i class="bi bi-graph-up" aria-hidden="true"></i>
                Laporan Penjualan
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <div class="sidebar-heading">Pintasan</div>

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

    <!-- KONTEN UTAMA -->
    <main class="admin-main">

        <div class="admin-products">

            <div class="admin-products-header">

                <div>
                    <h2>Manajemen Produk</h2>
                    <p>Daftar semua produk yang tersedia di toko Hibrizi.</p>
                    <?php if (($searchQuery ?? '') !== ''): ?>
                        <p class="admin-search-info">
                            Hasil pencarian "<strong><?= htmlspecialchars($searchQuery) ?></strong>":
                            <?= count($products) ?> produk ditemukan.
                            <a href="index.php?action=products-admin">Tampilkan semua</a>
                        </p>
                    <?php endif; ?>
                </div>

                <a
                    href="index.php?action=create-product"
                    class="admin-add-button"
                >
                    + Tambah Produk
                </a>

            </div>

            <!-- TABEL PRODUK -->
            <div class="admin-table-card">

                <div class="admin-table-scroll">

                    <table class="admin-products-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Kategori</th>
                                <th>Nama Produk</th>
                                <th>Merek</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($products)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($products as $product): ?>

                                    <tr>

                                        <td data-label="No" class="cell-no"><?= $no++ ?></td>

                                        <td data-label="Foto" class="cell-photo">
                                            <img
                                                class="admin-product-photo"
                                                src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                                                alt="Foto produk"
                                            >
                                        </td>

                                        <td data-label="Kategori">
                                            <?= htmlspecialchars($product['kategori'] ?? '-') ?>
                                        </td>

                                        <td data-label="Nama Produk" class="cell-title">
                                            <?= htmlspecialchars($product['nama_produk']) ?>
                                        </td>

                                        <td data-label="Merek">
                                            <?= htmlspecialchars($product['merek']) ?>
                                        </td>

                                        <td data-label="Harga">
                                            Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                        </td>

                                        <td data-label="Stok">
                                            <?php $stok = (int) $product['stok']; ?>
                                            <span class="admin-stock <?= $stok > 0 ? 'in-stock' : 'out-of-stock' ?>">
                                                <?= $stok > 0 ? $stok . ' Unit' : 'Habis' ?>
                                            </span>
                                        </td>

                                        <td data-label="Kondisi">
                                            <?= htmlspecialchars($product['kondisi']) ?>
                                        </td>

                                        <td data-label="Aksi" class="cell-actions">

                                            <div class="admin-product-actions">

                                                <a
                                                    href="index.php?action=edit-product&id=<?= (int)$product['id'] ?>"
                                                    class="admin-edit-button"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    class="admin-delete-form"
                                                    action="index.php?action=delete-product&id=<?= (int)$product['id'] ?>"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                                >
                                                    <button
                                                        type="submit"
                                                        class="admin-delete-button"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="admin-empty-row">
                                        <?= ($searchQuery ?? '') !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk.' ?>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
