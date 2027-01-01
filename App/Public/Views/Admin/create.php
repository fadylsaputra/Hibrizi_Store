<?php
$adminTitle = 'Tambah Produk';
$adminExtraCss = [];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="admin-layout">

    <!-- SIDEBAR ADMIN -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">Menu Admin</div>

        <nav class="sidebar-menu">
            <a href="index.php?action=dashboard">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard
            </a>

            <a href="index.php?action=products-admin" class="active">
                <i class="bi bi-box-seam" aria-hidden="true"></i> Kelola Produk
            </a>

            <a href="index.php?action=banners">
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

        <div class="sidebar-heading">Tambah Data</div>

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

        <div class="admin-product-form-wrapper">

            <div class="admin-product-form-card">

                <div class="admin-product-form-header">
                    <h2>Tambah Produk Baru</h2>
                  <!--  <p>Lengkapi informasi produk yang ingin ditambahkan ke toko.</p> -->
                </div>

                <form
                    action="index.php?action=store-product"
                    method="POST"
                    enctype="multipart/form-data"
                    class="admin-product-form"
                >
<!-- KATEGORI -->
<div class="admin-product-form-group">
    <label>Kategori Produk</label>

    <select name="kategori" id="kategoriProduk" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="iPhone">iPhone</option>
        <option value="Android">Android</option>
    </select>
</div>

<!-- GARANSI -->
<div class="admin-product-form-group" id="garansiWrapper" hidden>
    <label>Garansi iPhone (wajib)</label>

    <select name="garansi" id="garansi">
        <option value="">-- Pilih Garansi --</option>

        <?php foreach (['iBox', 'Inter', 'Ex Inter', 'Distributor', 'Tidak Ada'] as $g): ?>
            <option value="<?= htmlspecialchars($g) ?>">
                <?= htmlspecialchars($g) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <span class="admin-product-form-note">
        Isi jika kategori produk adalah iPhone.
    </span>
</div>

                    <!-- NAMA PRODUK -->
                    <div class="admin-product-form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" required>
                    </div>

                    <?php $groupClass = 'admin-product-form-group'; require __DIR__ . '/partials/brand-field.php'; ?>

                    <!-- HARGA -->
                    <div class="admin-product-form-group">
                        <label>Harga</label>
                        <input type="number" name="harga" min="0" required>
                    </div>

                    <!-- HARGA MODAL (hanya admin) -->
                    <div class="admin-product-form-group">
                        <label>Harga Modal <small>(harga beli, tidak tampil ke pelanggan)</small></label>
                        <input type="number" name="harga_modal" min="0" placeholder="Opsional, untuk laporan keuntungan">
                    </div>

                    <!-- STOK -->
                    <div class="admin-product-form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" min="1" value="1" required>
                    </div>

                    <!-- KONDISI -->
                    <div class="admin-product-form-group">
                        <label>Kondisi</label>

                        <select name="kondisi" required>
                            <option value="Baru">Baru</option>
                            <option value="Bekas">Bekas</option>
                        </select>
                    </div>

                    <!-- WARNA -->
                    <div class="admin-product-form-group">
                        <label>Warna</label>
                        <input type="text" name="warna">
                    </div>

                    <?php require __DIR__ . '/partials/spec-fields.php'; ?>

                    <!-- MEMORI INTERNAL -->
                    <div class="admin-product-form-group">
                        <label>Memori Internal</label>

                        <select name="memori_internal" required>
                            <?php foreach (['16GB', '32GB', '64GB', '128GB', '256GB', '512GB', '1TB', '2TB'] as $v): ?>
                                <option value="<?= $v ?>">
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="admin-product-form-group full-width">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"></textarea>
                    </div>

                    <!-- FOTO PRODUK UTAMA -->
                    <div class="admin-product-form-group full-width">
                        <label>Foto Utama Produk <small>(sampul katalog)</small></label>

                        <input
                            type="file"
                            name="foto"
                            id="fotoUtamaInput"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >

                        <div class="admin-upload-preview" id="previewUtama"></div>

                        <span class="admin-product-form-note">
                            Format gambar yang didukung: JPG, PNG, dan WEBP (maks. 5 MB per foto).
                        </span>
                    </div>

                    <!-- FOTO TAMBAHAN (MULTI-UPLOAD) -->
                    <div class="admin-product-form-group full-width">
                        <label>Foto Tambahan <small>(opsional)</small></label>

                        <input
                            type="file"
                            name="foto_tambahan[]"
                            id="fotoTambahanInput"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <div class="admin-upload-preview" id="previewTambahan"></div>

                        <span class="admin-product-form-note">
                            Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa foto sekaligus. Maks. 12 foto tambahan.
                        </span>
                    </div>

                    <!-- TOMBOL -->
                    <div class="admin-product-form-actions">

                        <a
                            href="index.php?action=products-admin"
                            class="admin-product-cancel-button"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="admin-product-save-button"
                        >
                            Simpan Produk
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>



<script>
(() => {
    const kategori = document.getElementById('kategoriProduk');
    const wrapper = document.getElementById('garansiWrapper');
    const garansi = document.getElementById('garansi');

    if (!kategori || !wrapper || !garansi) return;

    function sinkronkanGaransi() {
        const untukIphone = kategori.value === 'iPhone';
        wrapper.hidden = !untukIphone;
        garansi.disabled = !untukIphone;
        garansi.required = untukIphone;

        if (!untukIphone) {
            garansi.value = '';
        }
    }

    kategori.addEventListener('change', sinkronkanGaransi);
    sinkronkanGaransi();

    // Pratinjau foto utama & foto tambahan
    function bindPreview(inputId, containerId) {
        const input = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        if (!input || !container) return;
        input.addEventListener('change', () => {
            container.innerHTML = '';
            Array.from(input.files || []).forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.className = 'admin-preview-thumb';
                container.appendChild(img);
            });
        });
    }
    bindPreview('fotoUtamaInput', 'previewUtama');
    bindPreview('fotoTambahanInput', 'previewTambahan');

})();
</script>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
