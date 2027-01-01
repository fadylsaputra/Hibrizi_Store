<?php
$adminTitle = 'Dashboard Admin';
$adminExtraCss = ['/App/Public/CSS/pages/admin-dashboard-responsive.css?v=1'];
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

            <a href="index.php?action=dashboard" class="active">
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

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <div class="dash">

            <div class="dash-header">
                <h2>Dashboard Admin</h2>
                <!-- <p>Ringkasan dan pengelolaan toko Hibrizi.</p> -->
            </div>

            <!-- STATISTIK -->
            <div class="dash-grid">

                <div class="dash-card">
                    <span>Total Produk</span>
                    <strong><?= (int) $productStats['total'] ?></strong>
                </div>

                <div class="dash-card">
                    <span>Total Stok</span>
                    <strong><?= (int) $productStats['total_stok'] ?></strong>
                </div>

                <!-- <div class="dash-card warn">
                    <span>Stok Menipis (&le; 2)</span>
                    <strong><?= (int) $productStats['stok_menipis'] ?></strong>
                </div> -->

                <div class="dash-card">
                    <span>Banner Aktif</span>
                    <strong>
                        <?= (int) $bannerStats['aktif'] ?>
                        /
                        <?= (int) $bannerStats['total'] ?>
                    </strong>
                </div>

            </div>

           

        </div>

    </main>

</div>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
