<?php
$adminTitle = 'Kelola Testimoni';
$adminExtraCss = ['/App/Public/CSS/pages/admin-testimonials.css'];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-heading">Menu Admin</div>
        <nav class="sidebar-menu">
            <a href="index.php?action=dashboard"><i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard</a>
            <a href="index.php?action=products-admin"><i class="bi bi-box-seam" aria-hidden="true"></i> Kelola Produk</a>
            <a href="index.php?action=banners"><i class="bi bi-images" aria-hidden="true"></i> Kelola Banner</a>
            <a href="index.php?action=testimonials" class="active"><i class="bi bi-heart" aria-hidden="true"></i> Kelola Testimoni</a>
            <a href="index.php?action=orders-admin"><i class="bi bi-receipt" aria-hidden="true"></i> Kelola Orderan</a>
            <a href="index.php?action=laporan-penjualan"><i class="bi bi-graph-up" aria-hidden="true"></i> Laporan Penjualan</a>
        </nav>
        <div class="sidebar-divider"></div>
        <div class="sidebar-heading">Pintasan</div>
        <nav class="sidebar-menu">
            <a href="index.php?action=create-product"><i class="bi bi-plus-circle" aria-hidden="true"></i> Tambah Produk</a>
            <a href="index.php?action=create-banner"><i class="bi bi-plus-circle" aria-hidden="true"></i> Tambah Banner</a>
        </nav>
    </aside>
    <main class="admin-main">
        <section class="testimonial-admin">
            <header class="testimonial-admin-header">
                <div><h2>Kelola Testimoni</h2><p>Tambahkan foto pelanggan bersama HP yang dibeli beserta ulasannya.</p></div>
            </header>
            <?php if (isset($_GET['success'])): ?><div class="testimonial-alert">Data testimoni berhasil diperbarui.</div><?php endif; ?>
            <div class="testimonial-admin-grid">
                <form class="testimonial-form" action="index.php?action=store-testimonial" method="POST" enctype="multipart/form-data">
                    <h3>Tambah Testimoni</h3>
                    <label for="nama_pelanggan">Nama pelanggan</label>
                    <input id="nama_pelanggan" type="text" name="nama_pelanggan" maxlength="100" required placeholder="Nama pelanggan">
                    <label for="ulasan">Ulasan pelanggan</label>
                    <textarea id="ulasan" name="ulasan" rows="4" maxlength="1000" required placeholder="Tuliskan pengalaman pelanggan..."></textarea>
                    <label for="foto">Foto pelanggan bersama HP</label>
                    <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
                    <small>Format JPG, PNG, atau WEBP.</small>
                    <label for="status">Status tampilan</label>
                    <select id="status" name="status"><option value="Aktif">Tampilkan di beranda</option><option value="Nonaktif">Simpan tanpa ditampilkan</option></select>
                    <button type="submit" class="testimonial-submit">Simpan Testimoni</button>
                </form>
                <div class="testimonial-list-card">
                    <h3>Daftar Testimoni</h3>
                    <?php if (!empty($testimonials)): ?>
                        <div class="testimonial-admin-list">
                            <?php foreach ($testimonials as $item): ?>
                                <article class="testimonial-admin-item">
                                    <img src="/App/Public/Uploads/Testimoni/<?= htmlspecialchars($item['foto']) ?>" alt="Foto <?= htmlspecialchars($item['nama_pelanggan']) ?>">
                                    <div class="testimonial-admin-info">
                                        <strong><?= htmlspecialchars($item['nama_pelanggan']) ?></strong>
                                        <p><?= htmlspecialchars($item['ulasan']) ?></p>
                                        <span class="testimonial-status <?= $item['status'] === 'Aktif' ? 'is-active' : '' ?>"><?= htmlspecialchars($item['status']) ?></span>
                                    </div>
                                    <div class="testimonial-admin-actions">
                                        <form action="index.php?action=update-testimonial-status" method="POST">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $item['status'] === 'Aktif' ? 'Nonaktif' : 'Aktif' ?>">
                                            <button type="submit" class="testimonial-toggle"><?= $item['status'] === 'Aktif' ? 'Sembunyikan' : 'Tampilkan' ?></button>
                                        </form>
                                        <form action="index.php?action=delete-testimonial" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <button type="submit" class="testimonial-delete">Hapus</button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?><p class="testimonial-empty">Belum ada testimoni yang ditambahkan.</p><?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</div>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
