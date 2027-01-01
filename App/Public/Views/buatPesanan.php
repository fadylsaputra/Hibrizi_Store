<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan Hibrizi Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/order.css?v=3">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<div class="ord-page">

    <h1 class="ord-title">Buat Pesanan</h1>
    <p class="ord-subtitle">Lengkapi data berikut agar pesanan Anda dapat kami proses.</p>

    <div class="ord-steps">
        <div class="ord-step done"><span class="ord-step-num">&#10003;</span> Pilih Produk</div>
        <span class="ord-step-line"></span>
        <div class="ord-step active"><span class="ord-step-num">2</span> Data Pemesan</div>
        <span class="ord-step-line"></span>
        <div class="ord-step"><span class="ord-step-num">3</span> Selesai</div>
    </div>

    <div class="ord-layout">

        <!-- FORM -->
        <div class="ord-card">
            <div class="ord-card-title">Data Pemesan</div>

            <?php if ($error !== ''): ?>
                <div class="ord-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (!empty($usingSavedAddress)): ?>
                <div class="ord-saved">
                    Data di bawah diisi otomatis dari alamat tersimpan di profil Anda.
                    <a href="index.php?action=profil&amp;tab=alamat&amp;return=<?= rawurlencode('index.php?action=buat-pesanan&id=' . (int) $product['id']) ?>">Ubah alamat</a>
                </div>
            <?php elseif (empty($savedAddress)): ?>
                <div class="ord-saved ord-saved-tip">
                    Malas mengisi data setiap kali memesan?
                    <a href="index.php?action=profil&amp;tab=alamat&amp;return=<?= rawurlencode('index.php?action=buat-pesanan&id=' . (int) $product['id']) ?>">Simpan alamat di profil</a>
                    dan data ini akan terisi otomatis.
                </div>
            <?php endif; ?>

            <form action="index.php?action=simpan-pesanan" method="POST" enctype="multipart/form-data" id="orderForm">

                <input type="hidden" name="order_token" value="<?= htmlspecialchars($_SESSION['order_token']) ?>">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <div class="ord-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" maxlength="50" required
                           placeholder="Nama penerima"
                           value="<?= htmlspecialchars($old['nama']) ?>">
                </div>

                <div class="ord-field">
                    <label for="no_hp">Nomor HP</label>
                    <input type="tel" id="no_hp" name="no_hp" maxlength="20" required
                           placeholder="081234567890"
                           value="<?= htmlspecialchars($old['no_hp']) ?>">
                    <div class="ord-hint">Gunakan nomor aktif (WhatsApp) untuk konfirmasi pesanan.</div>
                </div>

                <div class="ord-field">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" maxlength="500" required
                              placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos"><?= htmlspecialchars($old['alamat']) ?></textarea>
                </div>

                <!-- METODE PEMBAYARAN -->
                <div class="ord-field">
                    <label>Metode Pembayaran</label>
                    <div class="ord-pay-options">
                        <label class="ord-pay-option">
                            <input type="radio" name="metode_pembayaran" value="COD"
                                   <?= ($old['metode'] ?? 'COD') === 'COD' ? 'checked' : '' ?>>
                            <span>
                                <strong>COD</strong>
                                <small>Bayar di tempat saat barang diterima</small>
                            </span>
                        </label>
                        <label class="ord-pay-option">
                            <input type="radio" name="metode_pembayaran" value="Transfer"
                                   <?= ($old['metode'] ?? '') === 'Transfer' ? 'checked' : '' ?>>
                            <span>
                                <strong>Transfer</strong>
                                <small>Transfer ke rekening toko, kirim bukti bayar</small>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- DETAIL TRANSFER (tampil hanya jika memilih Transfer) -->
                <?php
                    $produkKategori = hibrizi_normalize_category($product['kategori'] ?? 'Android');
                    $hasMultipleBanks = count($bankAccounts) > 1;
                    $selectedBank = (string) ($old['bank_tujuan'] ?? ($bankAccounts[0]['code'] ?? ''));
                ?>
                <div class="ord-transfer" id="transferBox" hidden>
                    <div class="ord-bank">
                        <div class="ord-bank-header">
                            <div>
                                <div class="ord-bank-label">Transfer ke rekening kategori <?= htmlspecialchars($produkKategori) ?></div>
                                <small class="ord-bank-sub">
                                    <?= $hasMultipleBanks
                                        ? 'Pilih salah satu rekening resmi berikut, lalu unggah bukti transfer.'
                                        : 'Silakan transfer ke rekening resmi berikut, lalu unggah bukti transfer.' ?>
                                </small>
                            </div>
                            <span class="ord-cat-badge cat-<?= strtolower($produkKategori) ?>"><?= htmlspecialchars($produkKategori) ?></span>
                        </div>

                        <div class="ord-bank-list">
                            <?php foreach ($bankAccounts as $idx => $acct): ?>
                                <?php
                                    $code = (string) $acct['code'];
                                    $cleanNum = preg_replace('/\D+/', '', (string) $acct['account']);
                                    $isChecked = $selectedBank === $code || ($selectedBank === '' && $idx === 0);
                                ?>
                                <label class="ord-bank-item<?= $hasMultipleBanks ? ' selectable' : '' ?>">
                                    <?php if ($hasMultipleBanks): ?>
                                        <input type="radio" class="ord-bank-radio" name="bank_tujuan"
                                               value="<?= htmlspecialchars($code) ?>"
                                               <?= $isChecked ? 'checked' : '' ?>>
                                    <?php else: ?>
                                        <input type="hidden" name="bank_tujuan" value="<?= htmlspecialchars($code) ?>">
                                    <?php endif; ?>
                                    <div class="ord-bank-item-body">
                                        <div class="ord-bank-name"><?= htmlspecialchars($acct['bank']) ?></div>
                                        <div class="ord-bank-number-row">
                                            <span class="ord-bank-number"><?= htmlspecialchars($acct['account']) ?></span>
                                            <button type="button" class="ord-copy js-copy-bank"
                                                    data-number="<?= htmlspecialchars($cleanNum) ?>">Salin</button>
                                        </div>
                                        <div class="ord-bank-holder">a.n. <?= htmlspecialchars($acct['holder']) ?></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="ord-bank-total">
                            Jumlah transfer: <strong>Rp <?= number_format($product['harga'], 0, ',', '.') ?></strong>
                        </div>
                    </div>

                    <div class="ord-field">
                        <label for="bukti_pembayaran">Bukti Pembayaran <span class="ord-required">*wajib</span></label>
                        <input type="file" id="bukti_pembayaran" name="bukti_pembayaran"
                               accept="image/jpeg,image/png,image/webp">
                        <div class="ord-hint">Foto/screenshot bukti transfer. Format JPG, PNG, atau WEBP, maksimal 5 MB.</div>
                        <img id="proofPreview" class="ord-proof-preview" alt="Pratinjau bukti pembayaran" hidden>
                    </div>
                </div>

                <button type="submit" class="ord-btn">Kirim Pesanan</button>
            </form>

            <a class="ord-back" href="index.php?action=detail-produk&id=<?= (int) $product['id'] ?>">&larr; Kembali ke detail produk</a>
        </div>

        <!-- RINGKASAN -->
        <div class="ord-card ord-sticky">
            <div class="ord-card-title">Ringkasan Pesanan</div>

            <div class="ord-product">
                <img src="/App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                     alt="<?= htmlspecialchars($product['nama_produk']) ?>">
                <div>
                    <div class="ord-product-name"><?= htmlspecialchars($product['nama_produk']) ?></div>
                    <div class="ord-chips">
                        <?php
                        $chips = $product;
                        $chips['ram'] = product_ram_label($product);
                        if (($product['kategori'] ?? '') === 'iPhone' && !empty($product['battery_health'])) {
                            $chips['battery'] = 'BH ' . (int) $product['battery_health'] . '%';
                        }
                        foreach (['kondisi', 'ram', 'battery', 'memori_internal', 'warna'] as $f): ?>
                            <?php if (!empty($chips[$f])): ?>
                                <span class="ord-chip"><?= htmlspecialchars($chips[$f]) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="ord-rows">
                <div class="ord-row">
                    <span>Jumlah</span>
                    <span>1 unit</span>
                </div>
                <div class="ord-row">
                    <span>Harga</span>
                    <span>Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
                </div>
                <div class="ord-row total">
                    <span>Total</span>
                    <span>Rp <?= number_format($product['harga'], 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="ord-note">
                Pesanan dan pembayaran akan dikonfirmasi oleh admin. Untuk Transfer, admin memeriksa bukti pembayaran Anda terlebih dahulu.
            </div>
        </div>

    </div>
</div>

<script>
(function () {
    var form = document.getElementById('orderForm');
    var box = document.getElementById('transferBox');
    var file = document.getElementById('bukti_pembayaran');
    var preview = document.getElementById('proofPreview');
    var maxBytes = 5 * 1024 * 1024;

    function isTransfer() {
        var checked = form.querySelector('input[name="metode_pembayaran"]:checked');
        return checked && checked.value === 'Transfer';
    }

    function sync() {
        var transfer = isTransfer();
        box.hidden = !transfer;
        file.required = transfer; // transfer wajib kirim bukti
    }

    form.querySelectorAll('input[name="metode_pembayaran"]').forEach(function (radio) {
        radio.addEventListener('change', sync);
    });
    sync();

    file.addEventListener('change', function () {
        var f = file.files[0];
        preview.hidden = true;
        if (!f) return;
        if (f.size > maxBytes) {
            alert('Ukuran file terlalu besar. Maksimal 5 MB.');
            file.value = '';
            return;
        }
        preview.src = URL.createObjectURL(f);
        preview.hidden = false;
    });

    form.querySelectorAll('.js-copy-bank').forEach(function (copyBtn) {
        copyBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var number = copyBtn.dataset.number;
            var done = function () {
                copyBtn.textContent = 'Tersalin \u2713';
                copyBtn.classList.add('copied');
                setTimeout(function () {
                    copyBtn.textContent = 'Salin';
                    copyBtn.classList.remove('copied');
                }, 2000);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(number).then(done);
            } else {
                var tmp = document.createElement('textarea');
                tmp.value = number;
                tmp.style.position = 'fixed';
                tmp.style.opacity = '0';
                document.body.appendChild(tmp);
                tmp.select();
                try { document.execCommand('copy'); done(); } catch (err) {}
                document.body.removeChild(tmp);
            }
        });
    });
})();
</script>

<?php $waKategori = $product['kategori'] ?? null; ?>
<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
