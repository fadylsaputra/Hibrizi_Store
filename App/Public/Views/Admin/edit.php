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
                        <div class="admin-label-row">
                            <label for="ramSelect">RAM</label>
                            <button type="button" class="admin-inline-add-btn" id="toggleAddRamBtn">+ Tambah RAM</button>
                        </div>
                        <select name="ram" id="ramSelect" required>
                            <?php
                            $ramList = $ramOptions ?? ['2GB','3GB','4GB','6GB','8GB','12GB','16GB','18GB','24GB'];
                            if (!empty($product['ram']) && !in_array($product['ram'], $ramList, true)) {
                                $ramList[] = $product['ram'];
                            }
                            foreach ($ramList as $v):
                            ?>
                                <option
                                    value="<?= htmlspecialchars($v) ?>"
                                    <?= $product['ram'] === $v ? 'selected' : '' ?>
                                >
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
                        <label>Galeri Foto Produk Saat Ini</label>
                        <?php if (($_GET['img_err'] ?? '') === 'last'): ?>
                            <div class="admin-inline-alert is-err">Minimal harus tersisa 1 foto produk.</div>
                        <?php elseif (($_GET['img_ok'] ?? '') === 'deleted'): ?>
                            <div class="admin-inline-alert is-ok">Foto berhasil dihapus dari galeri.</div>
                        <?php elseif (($_GET['img_ok'] ?? '') === 'primary'): ?>
                            <div class="admin-inline-alert is-ok">Foto utama produk berhasil diperbarui.</div>
                        <?php endif; ?>

                        <div class="admin-gallery-grid">
                            <?php
                            $galleryRows = !empty($productImages) ? $productImages : [];
                            if (empty($galleryRows) && !empty($product['foto'])):
                            ?>
                                <div class="admin-gallery-item is-primary">
                                    <span class="admin-gallery-badge">Utama</span>
                                    <img src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>" alt="Foto utama">
                                </div>
                            <?php else: ?>
                                <?php foreach ($galleryRows as $imgRow): ?>
                                    <?php $isPrimary = basename((string) $imgRow['foto']) === basename((string) $product['foto']); ?>
                                    <div class="admin-gallery-item<?= $isPrimary ? ' is-primary' : '' ?>">
                                        <?php if ($isPrimary): ?>
                                            <span class="admin-gallery-badge">Utama</span>
                                        <?php endif; ?>
                                        <img src="/App/Public/Uploads/<?= htmlspecialchars($imgRow['foto']) ?>" alt="Foto produk">
                                        <div class="admin-gallery-actions">
                                            <?php if (!$isPrimary): ?>
                                                <button type="button" class="admin-gal-btn primary js-img-action"
                                                        data-action="index.php?action=set-primary-product-image"
                                                        data-product-id="<?= (int) $product['id'] ?>"
                                                        data-image-id="<?= (int) $imgRow['id'] ?>">
                                                    Jadikan Utama
                                                </button>
                                            <?php endif; ?>
                                            <?php if (count($galleryRows) > 1): ?>
                                                <button type="button" class="admin-gal-btn danger js-img-action"
                                                        data-action="index.php?action=delete-product-image"
                                                        data-confirm="Hapus foto ini dari galeri produk?"
                                                        data-product-id="<?= (int) $product['id'] ?>"
                                                        data-image-id="<?= (int) $imgRow['id'] ?>">
                                                    Hapus
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <span class="admin-form-note">Foto bertanda "Utama" akan tampil sebagai sampul produk di katalog.</span>
                    </div>

                    <div class="admin-form-group full">
                        <label>Ganti Foto Utama (Opsional)</label>

                        <input
                            type="file"
                            name="foto"
                            id="fotoUtamaInput"
                            accept="image/jpeg,image/png,image/webp"
                        >
                        <div class="admin-upload-preview" id="previewUtama"></div>

                        <span class="admin-form-note">
                            Kosongkan jika tidak ingin mengganti foto utama.
                        </span>
                    </div>

                    <div class="admin-form-group full">
                        <label>Tambah Foto Baru ke Galeri (Opsional, bisa pilih lebih dari 1)</label>

                        <input
                            type="file"
                            name="foto_tambahan[]"
                            id="fotoTambahanInput"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >
                        <div class="admin-upload-preview" id="previewTambahan"></div>

                        <span class="admin-form-note">
                            Contoh: tampak belakang HP, sisi samping, layar menyala, atau kelengkapan dus. Maks. 12 foto per unggahan.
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

    // Form tersembunyi untuk aksi hapus / jadikan foto utama (menghindari nested form)
    const adminCsrf = <?= json_encode($adminCsrf ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    document.querySelectorAll('.js-img-action').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.dataset.confirm && !confirm(btn.dataset.confirm)) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = btn.dataset.action;
            [['product_id', btn.dataset.productId], ['image_id', btn.dataset.imageId], ['csrf', adminCsrf]].forEach(([k, v]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = k;
                input.value = v;
                form.appendChild(input);
            });
            document.body.appendChild(form);
            form.submit();
        });
    });

    // Pratinjau upload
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
