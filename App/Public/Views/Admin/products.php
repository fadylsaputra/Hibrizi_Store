
<link rel="stylesheet" href="/App/Public/CSS/style.css?v=2">

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">Menu Admin</div>

        <nav class="sidebar-menu">

            <a href="index.php?action=dashboard">
                <span>▦</span>
                Dashboard
            </a>

            <a href="index.php?action=products-admin" class="active">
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

            <a href="index.php?action=orders-admin">
                <span>▤</span>
                Kelola Orderan
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <div class="sidebar-heading">Pintasan</div>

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

    <!-- KONTEN UTAMA -->
    <main class="admin-main">

        <div class="admin-products">

            <div class="admin-products-header">

                <div>
                    <h2>Manajemen Produk</h2>
                    <p>Daftar semua produk yang tersedia di toko Hibrizi.</p>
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

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <img
                                                class="admin-product-photo"
                                                src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                                                alt="Foto produk"
                                            >
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($product['kategori'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($product['nama_produk']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($product['merek']) ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <span class="admin-stock <?= (int) $product['stok'] <= 2 ? 'low' : '' ?>">
                                                <?= (int) $product['stok'] <= 0
                                                    ? 'Habis'
                                                    : (int) $product['stok'] . ' Unit' ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($product['kondisi']) ?>
                                        </td>

                                        <td>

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
                                        Belum ada produk.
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
