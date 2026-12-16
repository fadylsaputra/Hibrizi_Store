<?php
$adminTitle = 'Kelola Banner';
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
                <i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard
            </a>

            <a href="index.php?action=products-admin">
                <i class="bi bi-box-seam" aria-hidden="true"></i> Kelola Produk
            </a>

            <a href="index.php?action=banners" class="active">
                <i class="bi bi-images" aria-hidden="true"></i> Kelola Banner
            </a>

            <a href="index.php?action=testimonials">
                <i class="bi bi-heart" aria-hidden="true"></i> Kelola Testimoni
            </a>

            <a href="index.php?action=orders-admin">
                <i class="bi bi-receipt" aria-hidden="true"></i> Kelola Orderan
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
                <i class="bi bi-plus-circle" aria-hidden="true"></i> Tambah Produk
            </a>

            <a href="index.php?action=create-banner">
                <i class="bi bi-plus-circle" aria-hidden="true"></i> Tambah Banner
            </a>
        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="admin-main">

        <div class="admin-banners">

            <div class="admin-banners-header">
                <div>
                    <h2>Manajemen Banner</h2>
                    <p>Kelola gambar banner yang ditampilkan pada halaman toko.</p>
                </div>

                <a href="index.php?action=create-banner" class="admin-add-button">
                    + Tambah Banner
                </a>
            </div>

            <div class="admin-banner-table-card">

                <div class="admin-banner-table-scroll">

                    <table class="admin-banners-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($banners as $index => $banner): ?>

                                <tr>
                                    <td data-label="No" class="cell-no"><?= $index + 1 ?></td>

                                    <td data-label="Gambar" class="cell-photo">
                                        <img
                                            src="/App/Public/Uploads/Banner/<?= htmlspecialchars($banner['gambar']) ?>"
                                            class="admin-banner-photo"
                                            alt="Banner <?= htmlspecialchars($banner['judul']) ?>"
                                        >
                                    </td>

                                    <td data-label="Judul" class="cell-title">
                                        <?= htmlspecialchars($banner['judul']) ?>
                                    </td>

                                    <td data-label="Jenis">
                                        <?= htmlspecialchars($banner['jenis']) ?>
                                    </td>

                                    <td data-label="Status">
                                        <span class="admin-banner-status">
                                            <?= htmlspecialchars($banner['status']) ?>
                                        </span>
                                    </td>

                                    <td data-label="Urutan">
                                        <?= htmlspecialchars($banner['urutan']) ?>
                                    </td>

                                    <td data-label="Aksi" class="cell-actions">
                                        <div class="admin-banner-actions">

                                            <a
                                                href="index.php?action=edit-banner&id=<?= (int) $banner['id'] ?>"
                                                class="admin-banner-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="index.php?action=delete-banner&id=<?= (int) $banner['id'] ?>"
                                                method="POST"
                                                class="admin-banner-delete-form"
                                                onsubmit="return confirm('Yakin ingin menghapus banner ini?')"
                                            >
                                                <button
                                                    type="submit"
                                                    class="admin-banner-delete"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                            <?php if (empty($banners)): ?>
                                <tr>
                                    <td colspan="7" class="admin-banner-empty">
                                        Belum ada banner.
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
