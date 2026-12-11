
<link rel="stylesheet" href="/App/Public/CSS/pages/navbar.css?v=2">
<link rel="stylesheet" href="/App/Public/CSS/10-premium-theme.css?v=2">
<link rel="stylesheet" href="/App/Public/CSS/pages/product-features.css?v=2">

<?php
$currentAction = $_GET['action'] ?? 'beranda';
$searchQuery = trim($_GET['q'] ?? '');

$showFilterButton = in_array($currentAction, ['index', 'beranda', 'iphone', 'android'], true);
?>

<nav class="navbar">

    <div class="logo">
    <a href="index.php?action=beranda">
        <picture>
            <source type="image/webp" srcset="/App/Images/logo-hibrizi.webp">
            <img src="/App/Images/logo-hibrizi.png" alt="Hibrizi Store" width="300" height="200" decoding="async">
        </picture>
    </a>
</div>

    <div class="nav-menu">
        <a href="index.php?action=beranda">Beranda</a>
        <a href="index.php?action=iphone">iPhone</a>
        <a href="index.php?action=android">Android</a>
        <a href="index.php?action=wishlist">Wishlist <span class="nav-count" data-count="wishlist">0</span></a>
    </div>

    <!-- PENCARIAN: SEMBUNYI DI DETAIL PRODUK -->
    <?php if (!in_array($currentAction, ['detail-produk', 'buat-pesanan', 'wishlist'])): ?>

        <form action="index.php" method="GET" class="nav-search">

            <input
                type="hidden"
                name="action"
                value="<?= htmlspecialchars($currentAction, ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="text"
                name="q"
                placeholder="Cari produk, merek, RAM, warna, storage..."
                value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit">Cari</button>

            <?php if ($showFilterButton): ?>
                <button
                    type="button"
                    class="filter-toggle"
                    id="filterToggleButton"
                    aria-expanded="false"
                >
                    <span>☷</span>
                    Filter
                </button>
            <?php endif; ?>

        </form>

    <?php endif; ?>

    <!-- AKUN -->
    <div class="nav-account">

        <?php if (isset($_SESSION['user'])): ?>

            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                <a href="index.php?action=dashboard">Dashboard</a>
            <?php endif; ?>

            <a href="index.php?action=logout">Logout</a>

        <?php else: ?>

            <a href="index.php?action=login">Login</a>
            <a href="index.php?action=register">Daftar</a>

        <?php endif; ?>

    </div>

</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButton = document.getElementById('filterToggleButton');
    const filterPanel = document.getElementById('filterPanel');

    if (!filterButton || !filterPanel) return;

    filterPanel.hidden = true;

    filterButton.addEventListener('click', function () {

        const isHidden = filterPanel.hidden;

        filterPanel.hidden = !isHidden;

        filterButton.setAttribute(
            'aria-expanded',
            String(isHidden)
        );

    });

});
</script>

<script src="/App/Public/JS/product-features.js?v=2" defer></script>
