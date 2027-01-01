<?php $currentBrand = (string) ($product['merek'] ?? ''); ?>
<div class="<?= $groupClass ?> js-android-only">
    <label for="merekSelect">Merek</label>
    <select name="merek" id="merekSelect" required>
        <option value="">-- Pilih Merek --</option>
        <?php foreach (($brandOptions ?? []) as $brand): ?>
            <option value="<?= htmlspecialchars($brand) ?>" <?= strcasecmp($currentBrand, $brand) === 0 ? 'selected' : '' ?>>
                <?= htmlspecialchars($brand) ?>
            </option>
        <?php endforeach; ?>
        <option value="__lain__">+ Merek lain...</option>
    </select>
    <input type="text" name="merek_baru" id="merekBaru" maxlength="50" placeholder="Tulis nama merek baru" aria-label="Nama merek baru" hidden disabled>
</div>
<script>
(() => {
    const select = document.getElementById('merekSelect');
    const input = document.getElementById('merekBaru');
    const sync = () => {
        const other = select.value === '__lain__';
        input.hidden = !other;
        input.disabled = !other;
        input.required = other;
    };
    select.addEventListener('change', sync);
    sync();
})();
</script>
