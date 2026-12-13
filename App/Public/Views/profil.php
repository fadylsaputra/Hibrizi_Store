<?php
/**
 * Halaman profil pelanggan: tab Akun, Alamat, dan Pesanan Saya.
 * Variabel dari ViewController::profile():
 * $tab, $account, $firstName, $lastName, $address, $orders, $flash, $csrf, $returnTo, $statusLabels
 */
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

// Nilai form alamat: data lama (gagal validasi) > alamat tersimpan > default dari nama akun.
$old = $_SESSION['old_address'] ?? null;
unset($_SESSION['old_address']);
$form = $old ?: ($address ?: [
    'nama_depan' => $firstName,
    'nama_belakang' => $lastName,
    'alamat' => '', 'kota' => '', 'no_unit' => '', 'kelurahan' => '',
    'kecamatan' => '', 'kode_pos' => '', 'provinsi' => '', 'no_wa' => ''
]);
$form += ['nama_depan' => '', 'nama_belakang' => '', 'alamat' => '', 'kota' => '', 'no_unit' => '',
          'kelurahan' => '', 'kecamatan' => '', 'kode_pos' => '', 'provinsi' => '', 'no_wa' => ''];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Hibrizi Store</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/profile.css?v=1">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<main class="prf-page">

    <div class="prf-head">
        <div class="prf-avatar" aria-hidden="true"><?= $e(mb_strtoupper(mb_substr($firstName !== '' ? $firstName : 'U', 0, 1))) ?></div>
        <div>
            <h1>Halo, <?= $e($account['nama']) ?></h1>
            <p><?= $e($account['email']) ?></p>
        </div>
    </div>

    <nav class="prf-tabs" aria-label="Menu profil">
        <a href="index.php?action=profil&amp;tab=akun" class="<?= $tab === 'akun' ? 'active' : '' ?>">Akun</a>
        <a href="index.php?action=profil&amp;tab=alamat" class="<?= $tab === 'alamat' ? 'active' : '' ?>">Alamat</a>
        <a href="index.php?action=profil&amp;tab=pesanan" class="<?= $tab === 'pesanan' ? 'active' : '' ?>">Pesanan Saya</a>
    </nav>

    <?php if (!empty($flash)): ?>
        <div class="prf-flash <?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="status">
            <?= $e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?php if ($tab === 'akun'): ?>

        <section class="prf-card">
            <h2>Informasi Akun</h2>

            <form action="index.php?action=update-profil" method="POST" class="prf-form">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">

                <div class="prf-field">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" value="<?= $e($account['email']) ?>" readonly disabled>
                    <div class="prf-hint">Email dipakai untuk login dan tidak dapat diubah.</div>
                </div>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="nama_depan">Nama Depan</label>
                        <input type="text" id="nama_depan" name="nama_depan" maxlength="40" required
                               value="<?= $e($firstName) ?>">
                    </div>
                    <div class="prf-field">
                        <label for="nama_belakang">Nama Belakang</label>
                        <input type="text" id="nama_belakang" name="nama_belakang" maxlength="40"
                               value="<?= $e($lastName) ?>">
                    </div>
                </div>

                <button type="submit" class="prf-btn">Simpan Perubahan</button>
            </form>
        </section>

    <?php elseif ($tab === 'alamat'): ?>

        <section class="prf-card">
            <h2><?= $address ? 'Alamat Tersimpan' : 'Tambah Alamat' ?></h2>
            <p class="prf-lead">
                Alamat ini akan terisi otomatis di form pemesanan, jadi Anda tidak perlu mengetik ulang setiap kali membeli.
            </p>

            <?php if ($address): ?>
                <div class="prf-address-preview">
                    <strong><?= $e(UserAddress::fullName($address)) ?></strong>
                    <span><?= $e(UserAddress::formatFull($address)) ?></span>
                    <span>WhatsApp: <?= $e($address['no_wa']) ?></span>
                </div>
            <?php endif; ?>

            <form action="index.php?action=simpan-alamat" method="POST" class="prf-form">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <?php if ($returnTo !== ''): ?>
                    <input type="hidden" name="return" value="<?= $e($returnTo) ?>">
                <?php endif; ?>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="a_nama_depan">Nama Depan <b>*</b></label>
                        <input type="text" id="a_nama_depan" name="nama_depan" maxlength="50" required
                               value="<?= $e($form['nama_depan']) ?>">
                    </div>
                    <div class="prf-field">
                        <label for="a_nama_belakang">Nama Belakang</label>
                        <input type="text" id="a_nama_belakang" name="nama_belakang" maxlength="50"
                               value="<?= $e($form['nama_belakang']) ?>">
                    </div>
                </div>

                <div class="prf-field">
                    <label for="a_alamat">Alamat <b>*</b></label>
                    <input type="text" id="a_alamat" name="alamat" maxlength="255" required
                           placeholder="Nama jalan, RT/RW, patokan"
                           value="<?= $e($form['alamat']) ?>">
                </div>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="a_no_unit">Nomor Unit / Rumah</label>
                        <input type="text" id="a_no_unit" name="no_unit" maxlength="50"
                               placeholder="Contoh: No. 12 / Blok B3"
                               value="<?= $e($form['no_unit']) ?>">
                    </div>
                    <div class="prf-field">
                        <label for="a_kelurahan">Kelurahan <b>*</b></label>
                        <input type="text" id="a_kelurahan" name="kelurahan" maxlength="100" required
                               value="<?= $e($form['kelurahan']) ?>">
                    </div>
                </div>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="a_kecamatan">Kecamatan <b>*</b></label>
                        <input type="text" id="a_kecamatan" name="kecamatan" maxlength="100" required
                               value="<?= $e($form['kecamatan']) ?>">
                    </div>
                    <div class="prf-field">
                        <label for="a_kota">Kota / Kabupaten <b>*</b></label>
                        <input type="text" id="a_kota" name="kota" maxlength="100" required
                               value="<?= $e($form['kota']) ?>">
                    </div>
                </div>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="a_provinsi">Provinsi <b>*</b></label>
                        <input type="text" id="a_provinsi" name="provinsi" maxlength="100" required
                               value="<?= $e($form['provinsi']) ?>">
                    </div>
                    <div class="prf-field">
                        <label for="a_kode_pos">Kode Pos <b>*</b></label>
                        <input type="text" id="a_kode_pos" name="kode_pos" maxlength="5" required
                               inputmode="numeric" pattern="\d{5}" placeholder="5 digit"
                               value="<?= $e($form['kode_pos']) ?>">
                    </div>
                </div>

                <div class="prf-field">
                    <label for="a_no_wa">Nomor Telepon WhatsApp Aktif <b>*</b></label>
                    <input type="tel" id="a_no_wa" name="no_wa" maxlength="20" required
                           placeholder="081234567890"
                           value="<?= $e($form['no_wa']) ?>">
                    <div class="prf-hint">Dipakai admin untuk konfirmasi pesanan.</div>
                </div>

                <button type="submit" class="prf-btn"><?= $returnTo !== '' ? 'Simpan &amp; Lanjut Memesan' : 'Simpan Alamat' ?></button>
            </form>
        </section>

    <?php else: ?>

        <section class="prf-card">
            <h2>Pesanan Saya</h2>

            <?php if (empty($orders)): ?>
                <div class="prf-empty">
                    Anda belum pernah membuat pesanan.
                    <a href="index.php?action=beranda">Mulai belanja</a>
                </div>
            <?php else: ?>
                <div class="prf-orders">
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $status = (string) $order['status'];
                        $label = $statusLabels[$status] ?? ucfirst($status);
                        $flow = ['menunggu', 'diproses', 'dikirim', 'selesai'];
                        $stepIndex = array_search($status, $flow, true);
                        ?>
                        <a class="prf-order" href="index.php?action=pesanan-detail&amp;id=<?= (int) $order['id'] ?>">
                            <?php if (!empty($order['foto'])): ?>
                                <img src="/App/Public/Uploads/<?= $e($order['foto']) ?>" alt="">
                            <?php else: ?>
                                <div class="prf-noimg">No Image</div>
                            <?php endif; ?>

                            <div class="prf-order-body">
                                <div class="prf-order-top">
                                    <strong><?= $e($order['nama_produk']) ?></strong>
                                    <span class="prf-badge st-<?= $e($status) ?>"><?= $e($label) ?></span>
                                </div>
                                <div class="prf-order-meta">
                                    #<?= str_pad((string) (int) $order['id'], 5, '0', STR_PAD_LEFT) ?>
                                    &middot; <?= $e(date('d M Y, H:i', strtotime($order['created_at']))) ?>
                                </div>
                                <div class="prf-order-price">Rp <?= number_format((float) $order['harga'], 0, ',', '.') ?></div>

                                <?php if ($status !== 'dibatalkan'): ?>
                                    <div class="prf-mini" aria-hidden="true">
                                        <?php foreach ($flow as $i => $_step): ?>
                                            <i class="<?= $stepIndex !== false && $i <= $stepIndex ? 'on' : '' ?>"></i>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    <?php endif; ?>

</main>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
