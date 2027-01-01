<?php
$adminTitle = 'Edit Banner';
$adminExtraCss = [];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<?php
// Mengubah DATETIME MySQL menjadi format input datetime-local
$toLocal = function ($value) {
    return $value ? date('Y-m-d\TH:i', strtotime($value)) : '';
};
?>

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
                    <h2>Edit Banner</h2>
                    <p>Perbarui informasi dan pengaturan banner toko.</p>
                </div>

                <form
                    action="index.php?action=update-banner&id=<?= (int) $banner['id'] ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="admin-banner-form"
                >

                    <div class="admin-banner-form-group full-width">
                        <label>Judul Banner</label>
                        <input
                            type="text"
                            name="judul"
                            value="<?= htmlspecialchars($banner['judul']) ?>"
                            required
                        >
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Jenis Banner</label>
                        <select name="jenis" required>
                            <?php foreach (['Promosi Produk', 'Promo Toko', 'Pengumuman Event', 'Iklan Beranda'] as $jenis): ?>
                                <option
                                    value="<?= htmlspecialchars($jenis) ?>"
                                    <?= $banner['jenis'] === $jenis ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($jenis) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="Aktif" <?= $banner['status'] === 'Aktif' ? 'selected' : '' ?>>
                                Aktif
                            </option>

                            <option value="Nonaktif" <?= $banner['status'] === 'Nonaktif' ? 'selected' : '' ?>>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"><?= htmlspecialchars($banner['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Gambar Saat Ini</label>

                        <div class="admin-banner-image-preview">
                            <img
                                src="/App/Public/Uploads/Banner/<?= htmlspecialchars($banner['gambar']) ?>"
                                class="admin-banner-current-image"
                                alt="Gambar banner"
                            >

                            <span class="admin-banner-current-label">
                                <?= htmlspecialchars($banner['gambar']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Ganti Gambar (Opsional)</label>

                        <input
                            type="file"
                            name="gambar"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <span class="admin-banner-form-note">
                            Kosongkan jika tidak ingin mengganti gambar.
                            Format yang didukung: JPG, PNG, dan WEBP.
                        </span>
                    </div>

                    <div class="admin-banner-form-group full-width">
                        <label>Link Tujuan</label>

                        <input
                            type="text"
                            name="link"
                            value="<?= htmlspecialchars($banner['link'] ?? '') ?>"
                        >
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Urutan</label>

                        <input
                            type="number"
                            name="urutan"
                            min="0"
                            value="<?= (int) $banner['urutan'] ?>"
                        >
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Mulai Tampil</label>

                        <input
                            type="datetime-local"
                            name="mulai_tampil"
                            value="<?= htmlspecialchars($toLocal($banner['mulai_tampil'])) ?>"
                        >
                    </div>

                    <div class="admin-banner-form-group">
                        <label>Selesai Tampil</label>

                        <input
                            type="datetime-local"
                            name="selesai_tampil"
                            value="<?= htmlspecialchars($toLocal($banner['selesai_tampil'])) ?>"
                        >
                    </div>

                    <div class="admin-banner-form-actions">

                        <a
                            href="index.php?action=banners"
                            class="admin-banner-cancel-button"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="admin-banner-save-button"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<?php require __DIR__ . '/cropper.php'; ?>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
