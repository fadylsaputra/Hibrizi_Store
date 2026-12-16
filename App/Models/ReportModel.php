<?php
require_once __DIR__ . '/SchemaHelper.php';

/**
 * Laporan penjualan & keuntungan untuk admin.
 *
 * Penjualan dihitung dari pesanan yang sudah dikonfirmasi admin
 * (status diproses, dikirim, selesai). Pesanan "menunggu" dan "dibatalkan" tidak dihitung.
 *
 * Laba = harga jual - harga modal. Modal diambil dari pesanan (disalin saat dipesan);
 * jika kosong dipakai modal produk saat ini. Penjualan tanpa modal sama sekali
 * tidak dihitung ke laba dan dilaporkan di `totals.unknownCost`.
 */
class SalesReport {

    public const COUNTED_STATUSES = ['diproses', 'dikirim', 'selesai'];

    public const CATEGORIES = [
        'semua' => 'Semua',
        'iphone' => 'iPhone',
        'android' => 'Android'
    ];

    public const PERIODS = [
        '1-hari' => '1 Hari',
        '1-bulan' => '1 Bulan',
        '1-tahun' => '1 Tahun'
    ];

    private const TIMEZONE = 'Asia/Makassar'; // WITA (+08:00)
    private const DB_OFFSET = '+08:00';

    public const MONTH_NAMES = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
                                'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    private const MONTHS = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
        SchemaHelper::ensureCostColumns($db);
    }

    /**
     * @param array $input nilai mentah dari URL: tanggal (Y-m-d), bulan (1-12), tahun (Y)
     */
    public function build(string $category, string $period, array $input = []): array {

        if (!isset(self::CATEGORIES[$category])) {
            $category = 'semua';
        }
        if (!isset(self::PERIODS[$period])) {
            $period = '1-hari';
        }

        $tz = new DateTimeZone(self::TIMEZONE);
        $now = new DateTimeImmutable('now', $tz);

        $selected = $this->resolveSelection($period, $input, $now, $tz);
        [$start, $end, $buckets, $keyFormat, $rangeLabel] = $this->buildBuckets($period, $selected, $now, $tz);

        // Waktu pada kolom timestamp dibaca dalam WITA agar sama dengan jam toko.
        try {
            $this->conn->exec("SET time_zone = '" . self::DB_OFFSET . "'");
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][REPORT][TIMEZONE] ' . $exception->getMessage());
        }

        $statusPlaceholders = implode(',', array_fill(0, count(self::COUNTED_STATUSES), '?'));
        $sql = "SELECT o.created_at, o.harga,
                       COALESCE(o.harga_modal, p.harga_modal) AS modal,
                       p.nama_produk, p.kategori
                FROM orders o
                LEFT JOIN products p ON p.id = o.product_id
                WHERE o.status IN ($statusPlaceholders)
                  AND o.created_at >= ? AND o.created_at < ?";
        $params = self::COUNTED_STATUSES;
        $params[] = $start->format('Y-m-d H:i:s');
        $params[] = $end->format('Y-m-d H:i:s');

        if ($category !== 'semua') {
            $sql .= " AND p.kategori = ?";
            $params[] = $category === 'iphone' ? 'iPhone' : 'Android';
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $seriesNames = $category === 'semua' ? ['iPhone', 'Android'] : [$category === 'iphone' ? 'iPhone' : 'Android'];
        $revenue = [];
        $units = [];
        $zeroBuckets = array_fill_keys(array_keys($buckets), 0.0);
        foreach ($seriesNames as $name) {
            $revenue[$name] = $zeroBuckets;
            $units[$name] = $zeroBuckets;
        }

        // Keuntungan: hanya dari penjualan yang punya harga modal.
        $kRevenue = $zeroBuckets;
        $kCost = $zeroBuckets;
        $kProfit = $zeroBuckets;

        $products = [];
        $t = ['revenue' => 0.0, 'units' => 0, 'kRevenue' => 0.0, 'cost' => 0.0, 'unknown' => 0];

        foreach ($rows as $row) {
            $time = new DateTimeImmutable($row['created_at'], $tz);
            $key = $time->format($keyFormat);
            if (!isset($buckets[$key])) {
                continue;
            }

            $series = $row['kategori'] ?? 'Lainnya';
            $amount = (float) $row['harga'];
            $hasCost = $row['modal'] !== null;
            $cost = $hasCost ? (float) $row['modal'] : 0.0;

            if (!isset($revenue[$series])) {
                // Produk yang sudah dihapus dari katalog (kategori tidak diketahui).
                $revenue[$series] = $zeroBuckets;
                $units[$series] = $zeroBuckets;
            }

            $revenue[$series][$key] += $amount;
            $units[$series][$key] += 1;
            $t['revenue'] += $amount;
            $t['units']++;

            $name = $row['nama_produk'] ?? 'Produk dihapus';
            if (!isset($products[$name])) {
                $products[$name] = ['name' => $name, 'kategori' => $series, 'units' => 0,
                    'revenue' => 0.0, 'cost' => 0.0, 'profit' => 0.0, 'unknown' => 0];
            }
            $products[$name]['units']++;
            $products[$name]['revenue'] += $amount;

            if ($hasCost) {
                $kRevenue[$key] += $amount;
                $kCost[$key] += $cost;
                $kProfit[$key] += $amount - $cost;
                $t['kRevenue'] += $amount;
                $t['cost'] += $cost;
                $products[$name]['cost'] += $cost;
                $products[$name]['profit'] += $amount - $cost;
            } else {
                $t['unknown']++;
                $products[$name]['unknown']++;
            }
        }

        usort($products, static function ($a, $b) {
            return [$b['revenue'], $b['units']] <=> [$a['revenue'], $a['units']];
        });

        $toSeries = static function (array $matrix): array {
            $result = [];
            foreach ($matrix as $name => $values) {
                $result[] = ['name' => $name, 'data' => array_values($values)];
            }
            return $result;
        };

        $profit = $t['kRevenue'] - $t['cost'];

        return [
            'category' => $category,
            'categoryLabel' => self::CATEGORIES[$category],
            'period' => $period,
            'periodLabel' => self::PERIODS[$period],
            'rangeLabel' => $rangeLabel,
            'selected' => $selected,
            'yearOptions' => $this->yearOptions($now),
            'labels' => array_values($buckets),
            'metrics' => [
                'revenue' => $toSeries($revenue),
                'units' => $toSeries($units)
            ],
            // Grafik keuntungan: pendapatan, modal, dan laba (penjualan yang punya modal).
            'profitSeries' => [
                ['name' => 'Pendapatan', 'data' => array_values($kRevenue)],
                ['name' => 'Modal', 'data' => array_values($kCost)],
                ['name' => 'Laba', 'data' => array_values($kProfit)]
            ],
            'totals' => [
                'revenue' => $t['revenue'],
                'units' => $t['units'],
                'average' => $t['units'] > 0 ? $t['revenue'] / $t['units'] : 0,
                'cost' => $t['cost'],
                'profit' => $profit,
                'margin' => $t['kRevenue'] > 0 ? ($profit / $t['kRevenue']) * 100 : 0,
                'unknownCost' => $t['unknown'],
                'knownCost' => $t['units'] - $t['unknown']
            ],
            'products' => array_slice($products, 0, 30)
        ];
    }

    // Menormalkan pilihan waktu dari URL; tidak boleh melewati hari ini.
    private function resolveSelection(string $period, array $input, DateTimeImmutable $now, DateTimeZone $tz): array {

        $year = (int) ($input['tahun'] ?? $now->format('Y'));
        if ($year < 2000 || $year > (int) $now->format('Y')) {
            $year = (int) $now->format('Y');
        }

        $month = (int) ($input['bulan'] ?? $now->format('n'));
        if ($month < 1 || $month > 12) {
            $month = (int) $now->format('n');
        }
        if ($year === (int) $now->format('Y') && $month > (int) $now->format('n')) {
            $month = (int) $now->format('n');
        }

        $date = $now->setTime(0, 0, 0);
        $raw = (string) ($input['tanggal'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $raw, $tz);
            $errors = DateTimeImmutable::getLastErrors();
            $valid = $parsed && (!$errors || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));
            if ($valid && $parsed <= $now) {
                $date = $parsed;
            }
        }

        return [
            'tanggal' => $date->format('Y-m-d'),
            'bulan' => $month,
            'tahun' => $year
        ];
    }

    // Daftar tahun untuk pilihan: dari tahun pesanan pertama sampai tahun ini.
    private function yearOptions(DateTimeImmutable $now): array {
        $current = (int) $now->format('Y');
        try {
            $years = $this->conn->query("SELECT DISTINCT YEAR(created_at) AS year FROM orders WHERE created_at IS NOT NULL ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
            $years = array_values(array_unique(array_filter(array_map('intval', $years), static fn($y) => $y > 0 && $y <= $current)));
            $years[] = $current;
            rsort($years, SORT_NUMERIC);
            return $years;
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][REPORT][YEARS] ' . $exception->getMessage());
            return [$current];
        }
    }

    // Menyusun rentang waktu dan label sumbu X sesuai periode & pilihan waktu.
    private function buildBuckets(string $period, array $sel, DateTimeImmutable $now, DateTimeZone $tz): array {

        $buckets = [];

        if ($period === '1-hari') {
            $start = new DateTimeImmutable($sel['tanggal'] . ' 00:00:00', $tz);
            $end = $start->modify('+1 day');
            $isToday = $start->format('Y-m-d') === $now->format('Y-m-d');
            $lastHour = $isToday ? (int) $now->format('G') : 23;

            for ($h = 0; $h <= $lastHour; $h++) {
                $buckets[sprintf('%s %02d', $start->format('Y-m-d'), $h)] = sprintf('%02d:00', $h);
            }

            $label = ($isToday ? 'Hari ini, ' : '') . $start->format('j') . ' '
                . self::MONTH_NAMES[(int) $start->format('n')] . ' ' . $start->format('Y');

            return [$start, $end, $buckets, 'Y-m-d H', $label];
        }

        if ($period === '1-bulan') {
            $start = new DateTimeImmutable(sprintf('%04d-%02d-01 00:00:00', $sel['tahun'], $sel['bulan']), $tz);
            $end = $start->modify('+1 month');
            $days = (int) $start->format('t');
            $isCurrent = $start->format('Y-m') === $now->format('Y-m');
            $lastDay = $isCurrent ? (int) $now->format('j') : $days;

            for ($d = 1; $d <= $lastDay; $d++) {
                $day = $start->modify('+' . ($d - 1) . ' days');
                $buckets[$day->format('Y-m-d')] = (string) $d;
            }

            return [$start, $end, $buckets, 'Y-m-d', self::MONTH_NAMES[$sel['bulan']] . ' ' . $sel['tahun']];
        }

        // 1 tahun: Januari - Desember pada tahun terpilih (sampai bulan ini bila tahun berjalan).
        $start = new DateTimeImmutable(sprintf('%04d-01-01 00:00:00', $sel['tahun']), $tz);
        $end = $start->modify('+1 year');
        $lastMonth = $sel['tahun'] === (int) $now->format('Y') ? (int) $now->format('n') : 12;

        for ($m = 1; $m <= $lastMonth; $m++) {
            $buckets[sprintf('%04d-%02d', $sel['tahun'], $m)] = self::MONTHS[$m];
        }

        return [$start, $end, $buckets, 'Y-m', 'Tahun ' . $sel['tahun']];
    }
}
