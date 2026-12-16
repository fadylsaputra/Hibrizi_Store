<?php
$adminTitle = 'Edit Produk';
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

        <div class="admin-form-wrapper">

            <div class="admin-form-header">
                <h2>Edit Produk</h2>
                <p>Perbarui informasi produk yang tersedia di Hibrizi Store.</p>
            </div>

            <div class="admin-form-card">

                <form
                    class="admin-form"
                    action="index.php?action=update-product&id=<?= (int)$product['id'] ?>"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    <div class="admin-form-group">
                        <label>Kategori Produk</label>

                        <select name="kategori" id="kategoriProduk" required>
                            <?php foreach (['iPhone','Android'] as $k): ?>
                                <option
                                    value="<?= $k ?>"
                                    <?= ($product['kategori'] ?? '') === $k ? 'selected' : '' ?>
                                >
                                    <?= $k ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group" id="garansiWrap">
                        <label>Garansi iPhone (wajib)</label>

                        <select name="garansi" id="garansiProduk">
                            <option value="">-- Pilih Garansi --</option>

                            <?php foreach (['iBox','Inter','Ex Inter','Distributor','Tidak Ada'] as $g): ?>
                                <option
                                    value="<?= htmlspecialchars($g) ?>"
                                    <?= ($product['garansi'] ?? '') === $g ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($g) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label>Nama Produk</label>
                        <input
                            name="nama_produk"
                            required
                            value="<?= htmlspecialchars($product['nama_produk']) ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>Merek</label>
                        <input
                            name="merek"
                            required
                            value="<?= htmlspecialchars($product['merek']) ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>Harga</label>
                        <input
                            type="number"
                            name="harga"
                            min="0"
                            required
                            value="<?= htmlspecialchars($product['harga']) ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>Harga Modal <small>(harga beli, tidak tampil ke pelanggan)</small></label>
                        <input
                            type="number"
                            name="harga_modal"
                            min="0"
                            placeholder="Opsional, untuk laporan keuntungan"
                            value="<?= htmlspecialchars((string) ($product['harga_modal'] ?? '')) ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>Stok</label>
                        <input
                            type="number"
                            name="stok"
                            min="1"
                            required
                            value="<?= htmlspecialchars($product['stok']) ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>Kondisi</label>
                        <select name="kondisi" required>
                            <?php foreach (['Baru','Bekas'] as $v): ?>
                                <option
                                    value="<?= $v ?>"
                                    <?= $product['kondisi'] === $v ? 'selected' : '' ?>
                                >
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label>Warna</label>
                        <input
                            name="warna"
                            value="<?= htmlspecialchars($product['warna'] ?? '') ?>"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label>RAM</label>
                        <select name="ram" required>
                            <?php foreach (['2GB','3GB','4GB','6GB','8GB','12GB','16GB','18GB','24GB'] as $v): ?>
                                <option
                                    value="<?= $v ?>"
                                    <?= $product['ram'] === $v ? 'selected' : '' ?>
                                >
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label>Memori Internal</label>
                        <select name="memori_internal" required>
                            <?php foreach (['16GB','32GB','64GB','128GB','256GB','512GB','1TB','2TB'] as $v): ?>
                                <option
                                    value="<?= $v ?>"
                                    <?= $product['memori_internal'] === $v ? 'selected' : '' ?>
                                >
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="admin-form-group full">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"><?= htmlspecialchars($product['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="admin-form-group full">
                        <label>Foto Saat Ini</label>

                        <img
                            class="admin-current-photo"
                            src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                            alt="Foto produk"
                        >
                    </div>

                    <div class="admin-form-group full">
                        <label>Ganti Foto (Opsional)</label>

                        <input
                            type="file"
                            name="foto"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <span class="admin-form-note">
                            Kosongkan jika tidak ingin mengganti foto produk.
                        </span>
                    </div>

                    <div class="admin-form-actions">

                        <button type="submit" class="admin-btn-primary">
                            Simpan Perubahan
                        </button>

                        <a
                            href="index.php?action=products-admin"
                            class="admin-btn-secondary"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<script>
(() => {
    const kategori = document.getElementById('kategoriProduk');
    const wrap = document.getElementById('garansiWrap');
    const garansi = document.getElementById('garansiProduk');

    function sync() {
        const yes = kategori.value === 'iPhone';

        wrap.hidden = !yes;
        garansi.disabled = !yes;
        garansi.required = yes;

        if (!yes) {
            garansi.value = '';
        }
    }

    kategori.addEventListener('change', sync);
    sync();
})();
</script>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
