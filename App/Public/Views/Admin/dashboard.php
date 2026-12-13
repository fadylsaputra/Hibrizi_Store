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

            <a href="index.php?action=orders-admin">
                <span>▤</span>
                Kelola Orderan
            </a>

            <a href="index.php?action=laporan-penjualan">
                <span>▥</span>
                Laporan Penjualan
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

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <div class="dash">

            <div class="dash-header">
                <h2>Dashboard Admin</h2>
                <p>Ringkasan dan pengelolaan toko Hibrizi.</p>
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

                <div class="dash-card warn">
                    <span>Stok Menipis (&le; 2)</span>
                    <strong><?= (int) $productStats['stok_menipis'] ?></strong>
                </div>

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
