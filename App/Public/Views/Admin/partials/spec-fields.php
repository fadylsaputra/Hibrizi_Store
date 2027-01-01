<?php
$currentRam = (string) ($product['ram'] ?? '');
$currentExtra = (string) ($product['ram_tambahan'] ?? '');
$ramList = $ramOptions ?? [];
?>
<div class="<?= $groupClass ?> js-android-only">
    <div class="admin-label-row">
        <label for="ramSelect">RAM Utama</label>
        <button type="button" class="admin-inline-add-btn" id="toggleAddRamBtn">+ Tambah RAM</button>
    </div>
    <select name="ram" id="ramSelect">
        <option value="">-- Pilih RAM --</option>
        <?php foreach ($ramList as $v): ?>
            <option value="<?= htmlspecialchars($v) ?>" <?= $currentRam === $v ? 'selected' : '' ?>><?= htmlspecialchars($v) ?></option>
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

<div class="<?= $groupClass ?> js-android-only">
    <label for="ramTambahanSelect">RAM Tambahan <small>(opsional)</small></label>
    <select name="ram_tambahan" id="ramTambahanSelect">
        <option value="">Tidak ada</option>
        <?php foreach ($ramList as $v): ?>
            <option value="<?= htmlspecialchars($v) ?>" <?= $currentExtra === $v ? 'selected' : '' ?>><?= htmlspecialchars($v) ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="<?= $groupClass ?> js-iphone-only">
    <label for="batteryHealth">Battery Health (%) <small>(opsional)</small></label>
    <input type="number" name="battery_health" id="batteryHealth" min="1" max="100" step="1" placeholder="Contoh: 87"
           value="<?= htmlspecialchars((string) ($product['battery_health'] ?? '')) ?>">
</div>

<script>
(() => {
    const kategori = document.getElementById('kategoriProduk');
    const ramSelect = document.getElementById('ramSelect');
    const extraSelect = document.getElementById('ramTambahanSelect');

    // Field yang disembunyikan juga dinonaktifkan agar tidak ikut terkirim.
    function sync() {
        [['.js-android-only', 'Android'], ['.js-iphone-only', 'iPhone']].forEach(([selector, value]) => {
            const show = kategori.value === value;
            document.querySelectorAll(selector).forEach((group) => {
                group.hidden = !show;
                group.style.display = show ? '' : 'none';
                group.querySelectorAll('input, select').forEach((el) => { el.disabled = !show; });
            });
        });
        ramSelect.required = kategori.value === 'Android';
    }
    kategori.addEventListener('change', sync);
    sync();

    // Tambah opsi RAM baru (berlaku untuk RAM utama dan tambahan)
    const box = document.getElementById('ramAdderBox');
    const input = document.getElementById('newRamInput');
    const saveBtn = document.getElementById('saveNewRamBtn');
    const msg = document.getElementById('ramAdderMsg');
    const csrf = <?= json_encode($adminCsrf ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    document.getElementById('toggleAddRamBtn').addEventListener('click', () => {
        box.hidden = !box.hidden;
        if (!box.hidden) input.focus();
    });

    function refill(select, options, emptyLabel, selected) {
        select.replaceChildren(new Option(emptyLabel, ''), ...options.map((o) => new Option(o, o)));
        select.value = selected;
    }

    async function submitNewRam() {
        saveBtn.disabled = true;
        try {
            const body = new FormData();
            body.append('ram', input.value.trim());
            body.append('csrf', csrf);
            const res = await fetch('index.php?action=add-ram-option', { method: 'POST', body });
            const data = await res.json();
            msg.textContent = data.message || '';
            msg.className = 'admin-ram-msg ' + (data.success ? 'is-ok' : 'is-err');
            if (data.success) {
                refill(ramSelect, data.options, '-- Pilih RAM --', data.value);
                refill(extraSelect, data.options, 'Tidak ada', extraSelect.value);
                input.value = '';
            }
        } catch (err) {
            msg.textContent = 'Terjadi kesalahan koneksi.';
            msg.className = 'admin-ram-msg is-err';
        } finally {
            saveBtn.disabled = false;
        }
    }
    saveBtn.addEventListener('click', submitNewRam);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); submitNewRam(); }
    });
})();
</script>
