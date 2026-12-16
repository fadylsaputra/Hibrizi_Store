<?php
/**
 * Laporan penjualan admin.
 * Variabel dari ViewController::salesReport():
 * $report (array|null), $reportError, $activeCategory, $activePeriod
 */
$adminTitle = 'Laporan Penjualan';
$adminExtraCss = ['/App/Public/CSS/pages/admin-report.css?v=2'];
require APP_ROOT . '/App/Public/Layouts/admin/head.php';

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$rupiah = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};
$hasSales = $report && $report['totals']['units'] > 0;
$isProfit = ($view ?? 'penjualan') === 'keuntungan';
$sel = $report['selected'] ?? ['tanggal' => date('Y-m-d'), 'bulan' => (int) date('n'), 'tahun' => (int) date('Y')];

// Membuat URL laporan dengan mempertahankan pilihan yang sedang aktif.
$reportUrl = static function (array $override = []) use ($view, $activeCategory, $activePeriod, $sel): string {
    $params = array_merge([
        'action' => 'laporan-penjualan',
        'laporan' => $view,
        'kategori' => $activeCategory,
        'periode' => $activePeriod,
        'tanggal' => $sel['tanggal'],
        'bulan' => $sel['bulan'],
        'tahun' => $sel['tahun'],
    ], $override);

    return 'index.php?' . http_build_query($params);
};
?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">
            Menu Admin
        </div>

        <nav class="sidebar-menu">

            <a href="index.php?action=dashboard">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                Dashboard
            </a>

            <a href="index.php?action=products-admin">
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

            <a href="index.php?action=laporan-penjualan" class="active">
                <i class="bi bi-graph-up" aria-hidden="true"></i>
                Laporan Penjualan
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <div class="sidebar-heading">
            Pintasan
        </div>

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

    <main class="admin-main">

        <div class="rpt">

            <div class="rpt-header">
                <h2><?= $isProfit ? 'Laporan Keuntungan' : 'Laporan Penjualan' ?></h2>
                <p>
                    Dihitung dari pesanan berstatus <strong>diproses, dikirim, dan selesai</strong>.
                    Pesanan menunggu dan dibatalkan tidak dihitung.
                </p>
            </div>

            <!-- JENIS LAPORAN -->
            <div class="rpt-tabs" role="tablist">
                <a href="<?= $e($reportUrl(['laporan' => 'penjualan'])) ?>" class="<?= !$isProfit ? 'active' : '' ?>">Laporan Penjualan</a>
                <a href="<?= $e($reportUrl(['laporan' => 'keuntungan'])) ?>" class="<?= $isProfit ? 'active' : '' ?>">Laporan Keuntungan</a>
            </div>

            <!-- FILTER KATEGORI & PERIODE -->
            <div class="rpt-filters">

                <div class="rpt-group" role="group" aria-label="Kategori">
                    <?php foreach (SalesReport::CATEGORIES as $key => $label): ?>
                        <a href="<?= $e($reportUrl(['kategori' => $key])) ?>"
                           class="<?= $key === $activeCategory ? 'active' : '' ?>"><?= $e($label) ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="rpt-group" role="group" aria-label="Periode">
                    <?php foreach (SalesReport::PERIODS as $key => $label): ?>
                        <a href="<?= $e($reportUrl(['periode' => $key])) ?>"
                           class="<?= $key === $activePeriod ? 'active' : '' ?>"><?= $e($label) ?></a>
                    <?php endforeach; ?>
                </div>

                <!-- PILIH TANGGAL / BULAN / TAHUN -->
                <form method="GET" action="index.php" class="rpt-picker">
                    <input type="hidden" name="action" value="laporan-penjualan">
                    <input type="hidden" name="laporan" value="<?= $e($view) ?>">
                    <input type="hidden" name="kategori" value="<?= $e($activeCategory) ?>">
                    <input type="hidden" name="periode" value="<?= $e($activePeriod) ?>">

                    <?php if ($activePeriod === '1-hari'): ?>
                        <label>
                            <span>Tanggal</span>
                            <input type="date" name="tanggal" value="<?= $e($sel['tanggal']) ?>"
                                   max="<?= $e(date('Y-m-d')) ?>" onchange="this.form.submit()">
                        </label>
                    <?php elseif ($activePeriod === '1-bulan'): ?>
                        <label>
                            <span>Bulan</span>
                            <select name="bulan" onchange="this.form.submit()">
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                    <option value="<?= $m ?>" <?= $m === (int) $sel['bulan'] ? 'selected' : '' ?>><?= $e(SalesReport::MONTH_NAMES[$m]) ?></option>
                                <?php endfor; ?>
                            </select>
                        </label>
                        <label>
                            <span>Tahun</span>
                            <select name="tahun" onchange="this.form.submit()">
                                <?php foreach (($report['yearOptions'] ?? [(int) date('Y')]) as $y): ?>
                                    <option value="<?= (int) $y ?>" <?= (int) $y === (int) $sel['tahun'] ? 'selected' : '' ?>><?= (int) $y ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    <?php else: ?>
                        <label>
                            <span>Tahun</span>
                            <select name="tahun" onchange="this.form.submit()">
                                <?php foreach (($report['yearOptions'] ?? [(int) date('Y')]) as $y): ?>
                                    <option value="<?= (int) $y ?>" <?= (int) $y === (int) $sel['tahun'] ? 'selected' : '' ?>><?= (int) $y ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    <?php endif; ?>
                    <noscript><button type="submit" class="rpt-go">Tampilkan</button></noscript>
                </form>

            </div>

            <?php if ($reportError): ?>

                <div class="rpt-empty">Laporan sedang tidak dapat dimuat. Silakan muat ulang beberapa saat lagi.</div>

            <?php else: ?>

                <?php $tot = $report['totals']; ?>

                <div class="rpt-range">
                    <?= $e($report['categoryLabel']) ?> &middot; <?= $e($report['periodLabel']) ?>
                    <span><?= $e($report['rangeLabel']) ?></span>
                </div>

                <!-- RINGKASAN -->
                <?php if (!$isProfit): ?>
                    <div class="rpt-cards">
                        <div class="rpt-card">
                            <span>Total Pendapatan</span>
                            <strong><?= $e($rupiah($tot['revenue'])) ?></strong>
                        </div>
                        <div class="rpt-card">
                            <span>Unit Terjual</span>
                            <strong><?= (int) $tot['units'] ?></strong>
                        </div>
                        <div class="rpt-card">
                            <span>Rata-rata per Unit</span>
                            <strong><?= $e($rupiah($tot['average'])) ?></strong>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="rpt-cards four">
                        <div class="rpt-card">
                            <span>Pendapatan</span>
                            <strong><?= $e($rupiah($tot['revenue'])) ?></strong>
                        </div>
                        <div class="rpt-card">
                            <span>Total Modal</span>
                            <strong><?= $e($rupiah($tot['cost'])) ?></strong>
                        </div>
                        <div class="rpt-card profit <?= $tot['profit'] < 0 ? 'loss' : '' ?>">
                            <span>Laba Kotor</span>
                            <strong><?= $e($rupiah($tot['profit'])) ?></strong>
                        </div>
                        <div class="rpt-card">
                            <span>Margin</span>
                            <strong><?= $e(number_format($tot['margin'], 1, ',', '.')) ?>%</strong>
                        </div>
                    </div>

                    <?php if ($tot['unknownCost'] > 0): ?>
                        <div class="rpt-warn">
                            <strong><?= (int) $tot['unknownCost'] ?> dari <?= (int) $tot['units'] ?> penjualan</strong>
                            belum punya harga modal sehingga tidak dihitung ke laba.
                            Isi harga modal di <a href="index.php?action=products-admin">Kelola Produk</a>
                            (penjualan berikutnya otomatis memakai modal tersebut).
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- GRAFIK -->
                <div class="rpt-panel">

                    <div class="rpt-toolbar">
                        <div class="rpt-group small" role="group" aria-label="Jenis grafik" id="chartModes">
                            <button type="button" data-mode="bar" class="active">Balok</button>
                            <button type="button" data-mode="line">Garis</button>
                            <button type="button" data-mode="doughnut">Donat</button>
                        </div>

                        <?php if (!$isProfit): ?>
                            <div class="rpt-group small" role="group" aria-label="Metrik" id="chartMetrics">
                                <button type="button" data-metric="revenue" class="active">Pendapatan</button>
                                <button type="button" data-metric="units">Unit</button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!$hasSales): ?>
                        <div class="rpt-empty">
                            Belum ada penjualan pada periode ini.
                            Penjualan tercatat setelah status pesanan diubah menjadi <em>diproses</em> atau seterusnya
                            di menu <a href="index.php?action=orders-admin">Kelola Orderan</a>.
                        </div>
                    <?php elseif ($isProfit && $tot['knownCost'] === 0): ?>
                        <div class="rpt-empty">
                            Belum ada penjualan yang memiliki harga modal, jadi keuntungan belum bisa dihitung.
                            Isi <strong>Harga Modal</strong> pada produk di
                            <a href="index.php?action=products-admin">Kelola Produk</a>.
                        </div>
                    <?php else: ?>
                        <div class="rpt-canvas">
                            <canvas id="salesChart" role="img" aria-label="Grafik <?= $isProfit ? 'keuntungan' : 'penjualan' ?>"></canvas>
                        </div>
                        <p class="rpt-caption" id="chartCaption"></p>
                    <?php endif; ?>
                </div>

                <!-- TABEL PRODUK -->
                <?php if ($hasSales): ?>
                    <div class="rpt-panel">
                        <h3><?= $isProfit ? 'Keuntungan per Produk' : 'Produk Terlaris' ?></h3>
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Produk</th>
                                        <th>Kategori</th>
                                        <th class="num">Unit</th>
                                        <th class="num">Pendapatan</th>
                                        <?php if ($isProfit): ?>
                                            <th class="num">Modal</th>
                                            <th class="num">Laba</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $rows = $report['products'];
                                    if ($isProfit) {
                                        usort($rows, static fn($a, $b) => $b['profit'] <=> $a['profit']);
                                    }
                                    foreach (array_slice($rows, 0, 10) as $i => $product): ?>
                                        <tr>
                                            <td data-label="#"><?= $i + 1 ?></td>
                                            <td data-label="Produk"><?= $e($product['name']) ?></td>
                                            <td data-label="Kategori"><?= $e($product['kategori']) ?></td>
                                            <td data-label="Unit" class="num"><?= (int) $product['units'] ?></td>
                                            <td data-label="Pendapatan" class="num"><?= $e($rupiah($product['revenue'])) ?></td>
                                            <?php if ($isProfit): ?>
                                                <?php $known = $product['units'] - $product['unknown']; ?>
                                                <td data-label="Modal" class="num"><?= $known > 0 ? $e($rupiah($product['cost'])) : '-' ?></td>
                                                <td data-label="Laba" class="num <?= $product['profit'] < 0 ? 'neg' : 'pos' ?>">
                                                    <?= $known > 0 ? $e($rupiah($product['profit'])) : '<em class="muted">modal kosong</em>' ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>

    </main>

</div>

<?php if (!$reportError && $hasSales && !($isProfit && $report['totals']['knownCost'] === 0)): ?>
<script>
window.SALES_REPORT = <?= json_encode($report, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
window.SALES_REPORT_VIEW = <?= json_encode($isProfit ? 'keuntungan' : 'penjualan') ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script src="/App/Public/JS/admin-report.js?v=2" defer></script>
<?php endif; ?>

<?php require APP_ROOT . '/App/Public/Layouts/admin/foot.php'; ?>
