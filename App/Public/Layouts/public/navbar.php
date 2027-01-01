
<link rel="stylesheet" href="/App/Public/CSS/pages/navbar.css?v=3">
<link rel="stylesheet" href="/App/Public/CSS/10-premium-theme.css?v=2">
<link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=3">
<link rel="stylesheet" href="/App/Public/CSS/pages/filter-panel.css?v=1">

<?php
require_once APP_ROOT . '/App/Models/KeranjangModel.php';

$currentAction = $_GET['action'] ?? 'beranda';
$searchQuery = trim($_GET['q'] ?? '');

// Halaman admin: pencarian disembunyikan, kecuali di Kelola Produk (dipakai untuk cek stok).
$isAdminPage = in_array($currentAction, defined('HIBRIZI_ADMIN_ACTIONS') ? HIBRIZI_ADMIN_ACTIONS : [], true);
$isAdminStockSearch = $currentAction === 'products-admin';

$showFilterButton = in_array($currentAction, ['index', 'beranda', 'iphone', 'android'], true);

// Jumlah filter yang sedang aktif (ditampilkan sebagai badge pada tombol Filter).
$activeFilterCount = 0;
if ($showFilterButton && isset($filters) && is_array($filters)) {
    foreach ($filters as $selected) {
        $activeFilterCount += is_array($selected) ? count($selected) : 0;
    }
}

// Data keranjang akun (kosong untuk pengunjung yang belum login).
if (empty($_SESSION['keranjang_csrf'])) {
    $_SESSION['keranjang_csrf'] = bin2hex(random_bytes(32));
}
$keranjangIds = hibrizi_keranjang_ids();
?>

<script>
window.HIBRIZI_KERANJANG = <?= json_encode([
    'loggedIn' => isset($_SESSION['user']['id']),
    'ids' => $keranjangIds,
    'csrf' => $_SESSION['keranjang_csrf'],
    'toggleUrl' => 'index.php?action=keranjang-toggle',
    'loginUrl' => 'index.php?action=login'
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<nav class="navbar">

    <div class="logo">
    <a href="index.php?action=beranda">
        <picture>
            <source type="image/webp" srcset="/App/Images/logo-hibrizi.webp">
            <img src="/App/Images/logo-hibrizi.png" alt="Hibrizi Store" width="300" height="200" decoding="async">
        </picture>
    </a>
</div>

    <button type="button" class="nav-burger" id="navBurger" aria-expanded="false" aria-controls="navDrawer" aria-label="Buka menu">
        <span></span><span></span><span></span>
    </button>

    <!-- PENCARIAN: SEMBUNYI DI DETAIL PRODUK & HALAMAN ADMIN (kecuali Kelola Produk) -->
    <?php if ($isAdminStockSearch || (!$isAdminPage && !in_array($currentAction, ['detail-produk', 'buat-pesanan', 'keranjang', 'contact', 'kontak']))): ?>

        <form action="index.php" method="GET" class="nav-search">

            <input
                type="hidden"
                name="action"
                value="<?= htmlspecialchars($currentAction, ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="text"
                name="q"
                placeholder="<?= $isAdminStockSearch ? 'Cek stok: nama produk, merek, warna...' : 'Cari produk, merek, RAM, warna, storage...' ?>"
                value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit">Cari</button>

            <?php if ($isAdminStockSearch && $searchQuery !== ''): ?>
                <a class="nav-search-reset" href="index.php?action=products-admin">Reset</a>
            <?php endif; ?>

            <?php if ($showFilterButton): ?>
                <button
                    type="button"
                    class="filter-toggle"
                    id="filterToggleButton"
                    aria-expanded="<?= $activeFilterCount > 0 ? 'true' : 'false' ?>"
                    aria-controls="filterPanel"
                >
                    <svg class="filter-toggle-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                    Filter
                    <?php if ($activeFilterCount > 0): ?>
                        <span class="filter-toggle-badge" id="filterToggleBadge"><?= (int) $activeFilterCount ?></span>
                    <?php endif; ?>
                </button>
            <?php endif; ?>

        </form>

    <?php endif; ?>

    <div class="nav-drawer" id="navDrawer">

    <div class="nav-menu">
        <a href="index.php?action=beranda"<?= in_array($currentAction, ['index','beranda'], true) ? ' class="active" aria-current="page"' : '' ?>>Beranda</a>
        <a href="index.php?action=iphone"<?= $currentAction === 'iphone' ? ' class="active" aria-current="page"' : '' ?>>iPhone</a>
        <a href="index.php?action=android"<?= $currentAction === 'android' ? ' class="active" aria-current="page"' : '' ?>>Android</a>
        <a href="index.php?action=contact"<?= in_array($currentAction, ['contact', 'kontak'], true) ? ' class="active" aria-current="page"' : '' ?>>Kontak</a>
        <a href="index.php?action=keranjang"<?= $currentAction === 'keranjang' ? ' class="active" aria-current="page"' : '' ?>><i class="bi bi-cart3" aria-hidden="true"></i> <span class="nav-label">Keranjang</span> <span class="nav-count" data-count="keranjang"><?= count($keranjangIds) ?></span></a>
    </div>

    <!-- AKUN -->
    <div class="nav-account">

        <?php if (isset($_SESSION['user'])): ?>

            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <a href="index.php?action=dashboard">Dashboard</a>
            <?php endif; ?>

            <a href="index.php?action=profil"<?= in_array($currentAction, ['profil', 'pesanan-detail'], true) ? ' class="active"' : '' ?>>Profil</a>

            <a href="index.php?action=logout">Logout</a>

        <?php else: ?>

            <a href="index.php?action=login">Login</a>
            <a href="index.php?action=register">Daftar</a>

        <?php endif; ?>

    </div>

    </div>

</nav>

<script>
(() => {
    const nav = document.querySelector('.navbar');
    const burger = document.getElementById('navBurger');
    const setOpen = (open) => {
        nav.classList.toggle('is-menu-open', open);
        burger.setAttribute('aria-expanded', String(open));
        burger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    };
    const isOpen = () => nav.classList.contains('is-menu-open');

    burger.addEventListener('click', () => setOpen(!isOpen()));
    // Tutup saat mengetuk di luar menu, menekan Escape, atau layar melebar.
    document.addEventListener('click', (e) => { if (isOpen() && !nav.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && isOpen()) { setOpen(false); burger.focus(); } });
    window.matchMedia('(min-width: 901px)').addEventListener('change', () => setOpen(false));
    window.addEventListener('pageshow', () => setOpen(false));
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButton = document.getElementById('filterToggleButton');
    const filterPanel = document.getElementById('filterPanel');

    if (!filterButton || !filterPanel) return;

    // Panel terbuka otomatis bila ada filter yang sedang dipakai.
    const setOpen = function (open) {
        filterPanel.hidden = !open;
        filterButton.setAttribute('aria-expanded', String(open));
        filterButton.classList.toggle('is-open', open);
    };

    setOpen(filterPanel.dataset.open === '1');

    filterButton.addEventListener('click', function () {
        setOpen(filterPanel.hidden);
    });

    filterPanel.querySelectorAll('[data-filter-close]').forEach(function (closeButton) {
        closeButton.addEventListener('click', function () {
            setOpen(false);
            filterButton.focus();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !filterPanel.hidden) {
            setOpen(false);
            filterButton.focus();
        }
    });

});
</script>

<script src="/App/Public/JS/product-features.js?v=3" defer></script>
<link rel="stylesheet" href="/App/Public/CSS/pages/navbar-mobile.css?v=1">
