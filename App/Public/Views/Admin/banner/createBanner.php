<?php
$adminTitle = 'Tambah Banner';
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

        <div class="admin-banner-form-wrapper">

            <div class="admin-banner-form-card">

                <div class="admin-banner-form-header">
                    <h2>Tambah Banner</h2>
                    <p>Tambahkan banner baru untuk ditampilkan pada halaman toko.</p>
                </div>

                <form
                    action="index.php?action=store-banner"
                    method="POST"
                    enctype="multipart/form-data"
                    class="admin-banner-form"
                >

                    <div class="admin-banner-form-group full-width">
                        <label>Judul Banner</label>
                        <input type="text" name="judul" required>
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Jenis Banner</label>
                        <select name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Promosi Produk">Promosi Produk</option>
                            <option value="Promo Toko">Promo Toko</option>
                            <option value="Pengumuman Event">Pengumuman Event</option>
                            <option value="Iklan Beranda">Iklan Beranda</option>
                        </select>
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"></textarea>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Gambar Banner</label>
                        <input
                            type="file"
                            name="gambar"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >
                        <span class="admin-banner-form-note">
                            Format gambar yang didukung: JPG, PNG, dan WEBP.
                        </span>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Link Tujuan</label>
                        <input type="text" name="link" placeholder="Contoh: index.php?action=products">
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Urutan</label>
                        <input type="number" name="urutan" value="0" min="0">
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Mulai Tampil</label>
                        <input type="datetime-local" name="mulai_tampil">
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Selesai Tampil</label>
                        <input type="datetime-local" name="selesai_tampil">
                    </div>

                    <div class="admin-banner-form-actions">
                        <a
                            href="index.php?action=banners"
                            class="admin-banner-cancel-button"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="admin-banner-save-button"
                        >
                            Simpan Banner
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/cropper.php'; ?>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
