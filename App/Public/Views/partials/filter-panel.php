<?php
/**
 * Panel filter bersama (beranda, iPhone, Android).
 *
 * Variabel yang dibutuhkan:
 *   $filterOptions  array  field => daftar opsi
 *   $filters        array  field => opsi yang sedang dipilih
 *   $filterAction   string nilai ?action= tujuan form (beranda / iphone / android)
 *   $search         string kata pencarian yang dipertahankan
 */
$filterLabels = [
    'merek' => 'Merek',
    'garansi' => 'Garansi',
    'kondisi' => 'Kondisi',
    'ram' => 'RAM',
    'warna' => 'Warna',
    'memori_internal' => 'Storage / Memori'
];

$filterOptions = is_array($filterOptions ?? null) ? $filterOptions : [];
$filters = is_array($filters ?? null) ? $filters : [];
$filterSearch = trim((string) ($search ?? ''));

$filterSelectedTotal = 0;
foreach ($filters as $selected) {
    $filterSelectedTotal += is_array($selected) ? count($selected) : 0;
}

$filterResetUrl = 'index.php?action=' . rawurlencode((string) $filterAction)
    . ($filterSearch !== '' ? '&q=' . rawurlencode($filterSearch) : '');
?>
<form
    class="fp"
    id="filterPanel"
    method="GET"
    action="index.php"
    data-open="<?= $filterSelectedTotal > 0 ? '1' : '0' ?>"
    hidden
>
    <input type="hidden" name="action" value="<?= htmlspecialchars((string) $filterAction, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="q" value="<?= htmlspecialchars($filterSearch, ENT_QUOTES, 'UTF-8') ?>">

    <div class="fp-head">
        <div>
            <h2 class="fp-title">Filter Produk</h2>
            <p class="fp-sub">Pilih satu atau lebih opsi, lalu terapkan.</p>
        </div>
        <button type="button" class="fp-close" data-filter-close aria-label="Tutup filter">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <div class="fp-groups">
        <?php foreach ($filterOptions as $field => $options): ?>
            <?php if (empty($options)) continue; ?>
            <fieldset class="fp-group">
                <legend><?= htmlspecialchars($filterLabels[$field] ?? (string) $field) ?></legend>
                <div class="fp-chips">
                    <?php foreach ($options as $option): ?>
                        <label class="fp-chip">
                            <input
                                type="checkbox"
                                name="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>[]"
                                value="<?= htmlspecialchars((string) $option, ENT_QUOTES, 'UTF-8') ?>"
                                <?= in_array($option, $filters[$field] ?? [], true) ? 'checked' : '' ?>
                            >
                            <span><?= htmlspecialchars((string) $option) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        <?php endforeach; ?>
    </div>

    <div class="fp-foot">
        <span class="fp-count" id="filterSelectedCount" aria-live="polite"></span>
        <div class="fp-actions">
            <a class="fp-reset" href="<?= htmlspecialchars($filterResetUrl, ENT_QUOTES, 'UTF-8') ?>">Reset</a>
            <button type="submit" class="fp-apply">Terapkan Filter</button>
        </div>
    </div>
</form>

<script>
(function () {
    var form = document.getElementById('filterPanel');
    var counter = document.getElementById('filterSelectedCount');
    if (!form || !counter) return;

    function update() {
        var total = form.querySelectorAll('.fp-chip input:checked').length;
        counter.textContent = total > 0 ? total + ' filter dipilih' : 'Belum ada filter dipilih';
    }

    form.addEventListener('change', update);
    update();
})();
</script>
