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
                    <p>Lengkapi informasi produk yang ingin ditambahkan ke toko.</p>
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

                    <!-- MEREK -->
                    <div class="admin-product-form-group">
                        <label>Merek</label>
                        <input type="text" name="merek" required>
                    </div>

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

                    <!-- RAM (tetap ENUM, opsi bisa ditambah oleh admin) -->
                    <div class="admin-product-form-group">
                        <div class="admin-label-row">
                            <label for="ramSelect">RAM</label>
                            <button type="button" class="admin-inline-add-btn" id="toggleAddRamBtn">+ Tambah RAM</button>
                        </div>

                        <select name="ram" id="ramSelect" required>
                            <?php foreach (($ramOptions ?? ['2GB', '3GB', '4GB', '6GB', '8GB', '12GB', '16GB', '18GB', '24GB']) as $v): ?>
                                <option value="<?= htmlspecialchars($v) ?>">
                                    <?= htmlspecialchars($v) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="admin-ram-adder" id="ramAdderBox" hidden>
                            <div class="admin-ram-adder-row">
                                <input type="text" id="newRamInput" placeholder="Contoh: 32GB atau 10GB" maxlength="10">
                                <button type="button" id="saveNewRamBtn" class="admin-ram-save-btn">Simpan</button>
                            </div>
                            <small class="admin-ram-msg" id="ramAdderMsg" aria-live="polite"></small>
                        </div>
                    </div>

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
                        <label>Foto Utama Produk <small>(tampil sebagai sampul katalog, mis. bagian depan)</small></label>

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
                        <label>Foto Tambahan <small>(opsional, bisa pilih lebih dari 1 — mis. bagian belakang, samping, box)</small></label>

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

    // Tambah opsi RAM ENUM secara dinamis
    const toggleBtn = document.getElementById('toggleAddRamBtn');
    const adderBox = document.getElementById('ramAdderBox');
    const newInput = document.getElementById('newRamInput');
    const saveBtn = document.getElementById('saveNewRamBtn');
    const ramSelect = document.getElementById('ramSelect');
    const msg = document.getElementById('ramAdderMsg');
    const adminCsrf = <?= json_encode($adminCsrf ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    if (toggleBtn && adderBox && saveBtn && newInput && ramSelect) {
        toggleBtn.addEventListener('click', () => {
            adderBox.hidden = !adderBox.hidden;
            if (!adderBox.hidden) newInput.focus();
        });

        async function submitNewRam() {
            const val = newInput.value.trim();
            if (!val) {
                msg.textContent = 'Masukkan ukuran RAM terlebih dahulu (mis. 32GB).';
                msg.className = 'admin-ram-msg is-err';
                return;
            }
            saveBtn.disabled = true;
            msg.textContent = 'Menyimpan opsi RAM ke database...';
            msg.className = 'admin-ram-msg';
            try {
                const body = new FormData();
                body.append('ram', val);
                body.append('csrf', adminCsrf);
                const res = await fetch('index.php?action=add-ram-option', { method: 'POST', body });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    msg.textContent = data.message || 'Gagal menambahkan RAM.';
                    msg.className = 'admin-ram-msg is-err';
                    return;
                }
                ramSelect.innerHTML = '';
                (data.options || []).forEach((opt) => {
                    const el = document.createElement('option');
                    el.value = opt;
                    el.textContent = opt;
                    if (opt === data.value) el.selected = true;
                    ramSelect.appendChild(el);
                });
                newInput.value = '';
                msg.textContent = data.message;
                msg.className = 'admin-ram-msg is-ok';
            } catch (err) {
                msg.textContent = 'Terjadi kesalahan koneksi.';
                msg.className = 'admin-ram-msg is-err';
            } finally {
                saveBtn.disabled = false;
            }
        }

        saveBtn.addEventListener('click', submitNewRam);
        newInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitNewRam();
            }
        });
    }
})();
</script>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
