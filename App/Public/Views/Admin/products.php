<?php
$adminTitle = 'Kelola Produk';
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

        <div class="admin-products">

            <!-- PENCARIAN KHUSUS HP -->
            <form action="index.php" method="GET" class="admin-mobile-search" role="search">
                <input type="hidden" name="action" value="products-admin">
                <input type="search" name="q" aria-label="Cari produk" placeholder="Cek stok: nama, merek, warna..." value="<?= htmlspecialchars($searchQuery ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Cari</button>
            </form>

            <div class="admin-products-header">

                <div>
                    <h2>Manajemen Produk</h2>
                    <p>Daftar semua produk yang tersedia di toko Hibrizi.</p>
                    <?php if (($searchQuery ?? '') !== ''): ?>
                        <p class="admin-search-info">
                            Hasil pencarian "<strong><?= htmlspecialchars($searchQuery) ?></strong>":
                            <?= count($products) ?> produk ditemukan.
                            <a href="index.php?action=products-admin">Tampilkan semua</a>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="admin-products-header-actions">
                    <a
                        href="index.php?action=create-product"
                        class="admin-add-button"
                    >
                        + Tambah Produk
                    </a>
                </div>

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

                                        <td data-label="No" class="cell-no"><?= $no++ ?></td>

                                        <td data-label="Foto" class="cell-photo">
                                            <div class="admin-photo-wrap">
                                                <img
                                                    class="admin-product-photo"
                                                    src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                                                    alt="Foto produk"
                                                >
                                                <?php if ((int) ($product['image_count'] ?? 1) > 1): ?>
                                                    <span class="admin-photo-count" title="<?= (int) $product['image_count'] ?> foto"><?= (int) $product['image_count'] ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td data-label="Kategori">
                                            <?= htmlspecialchars($product['kategori'] ?? '-') ?>
                                        </td>

                                        <td data-label="Nama Produk" class="cell-title">
                                            <?= htmlspecialchars($product['nama_produk']) ?>
                                        </td>

                                        <td data-label="Merek">
                                            <?= htmlspecialchars($product['merek']) ?>
                                        </td>

                                        <td data-label="Harga">
                                            Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                        </td>

                                        <td data-label="Stok">
                                            <?php $stok = (int) $product['stok']; ?>
                                            <span class="admin-stock <?= $stok > 0 ? 'in-stock' : 'out-of-stock' ?>">
                                                <?= $stok > 0 ? $stok . ' Unit' : 'Habis' ?>
                                            </span>
                                        </td>

                                        <td data-label="Kondisi">
                                            <?= htmlspecialchars($product['kondisi']) ?>
                                        </td>

                                        <td data-label="Aksi" class="cell-actions">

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
                                        <?= ($searchQuery ?? '') !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk.' ?>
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

<!-- MODAL KELOLA OPSI RAM (ENUM) -->
<div class="admin-modal" id="ramModal" hidden>
    <div class="admin-modal-box" role="dialog" aria-modal="true" aria-labelledby="ramModalTitle">
        <div class="admin-modal-head">
            <div>
                <h3 id="ramModalTitle">Kelola Opsi RAM (ENUM)</h3>
                <p>Tambah atau hapus pilihan RAM pada kolom <code>products.ram</code> tanpa mengubah tipe ENUM.</p>
            </div>
            <button type="button" class="admin-modal-close" id="closeRamModalBtn" aria-label="Tutup">&times;</button>
        </div>

        <div class="admin-ram-modal-add">
            <input type="text" id="modalNewRamInput" placeholder="Contoh: 32GB, 10GB, 512MB, 1TB" maxlength="10">
            <button type="button" class="admin-btn-primary" id="modalAddRamBtn">+ Tambah</button>
        </div>
        <small class="admin-ram-msg" id="modalRamMsg" aria-live="polite"></small>

        <div class="admin-ram-chip-list" id="ramChipList"></div>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('ramModal');
    const openBtn = document.getElementById('openRamModalBtn');
    const closeBtn = document.getElementById('closeRamModalBtn');
    const addBtn = document.getElementById('modalAddRamBtn');
    const input = document.getElementById('modalNewRamInput');
    const msg = document.getElementById('modalRamMsg');
    const list = document.getElementById('ramChipList');
    const csrf = <?= json_encode($adminCsrf ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    let options = <?= json_encode(array_values($ramOptions ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    let usage = <?= json_encode($ramUsage ?? new stdClass(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    function renderList() {
        list.innerHTML = '';
        options.forEach((opt) => {
            const count = Number(usage[opt] || 0);
            const chip = document.createElement('div');
            chip.className = 'admin-ram-chip';
            const label = document.createElement('span');
            label.textContent = opt;
            chip.appendChild(label);

            const meta = document.createElement('small');
            meta.textContent = count > 0 ? `${count} produk` : 'kosong';
            chip.appendChild(meta);

            if (count === 0 && options.length > 1) {
                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'admin-ram-chip-del';
                del.title = `Hapus opsi ${opt}`;
                del.textContent = '×';
                del.addEventListener('click', () => removeRam(opt));
                chip.appendChild(del);
            }
            list.appendChild(chip);
        });
    }

    async function addRam() {
        const val = input.value.trim();
        if (!val) {
            msg.textContent = 'Masukkan ukuran RAM terlebih dahulu.';
            msg.className = 'admin-ram-msg is-err';
            return;
        }
        addBtn.disabled = true;
        msg.textContent = 'Memperbarui ENUM RAM...';
        msg.className = 'admin-ram-msg';
        try {
            const body = new FormData();
            body.append('ram', val);
            body.append('csrf', csrf);
            const res = await fetch('index.php?action=add-ram-option', { method: 'POST', body });
            const data = await res.json();
            msg.textContent = data.message || '';
            msg.className = 'admin-ram-msg ' + (data.success ? 'is-ok' : 'is-err');
            if (data.options) options = data.options;
            if (data.usage) usage = data.usage;
            if (data.success) input.value = '';
            renderList();
        } catch (err) {
            msg.textContent = 'Terjadi kesalahan koneksi.';
            msg.className = 'admin-ram-msg is-err';
        } finally {
            addBtn.disabled = false;
        }
    }

    async function removeRam(opt) {
        if (!confirm(`Hapus opsi RAM "${opt}" dari daftar ENUM?`)) return;
        msg.textContent = 'Menghapus opsi RAM...';
        msg.className = 'admin-ram-msg';
        try {
            const body = new FormData();
            body.append('ram', opt);
            body.append('csrf', csrf);
            const res = await fetch('index.php?action=delete-ram-option', { method: 'POST', body });
            const data = await res.json();
            msg.textContent = data.message || '';
            msg.className = 'admin-ram-msg ' + (data.success ? 'is-ok' : 'is-err');
            if (data.options) options = data.options;
            if (data.usage) usage = data.usage;
            renderList();
        } catch (err) {
            msg.textContent = 'Terjadi kesalahan koneksi.';
            msg.className = 'admin-ram-msg is-err';
        }
    }

    openBtn?.addEventListener('click', () => {
        renderList();
        msg.textContent = '';
        modal.hidden = false;
        input.focus();
    });
    closeBtn.addEventListener('click', () => { modal.hidden = true; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) modal.hidden = true; });
    addBtn.addEventListener('click', addRam);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); addRam(); }
    });
})();
</script>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
