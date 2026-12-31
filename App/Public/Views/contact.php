<?php
$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak HibriziStore</title>
    <?php require_once APP_ROOT . '/App/Public/Layouts/public/header.php'; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/contact.css?v=1">
</head>
<body>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/navbar.php'; ?>

<main class="contact-page">

    <section class="contact-hero">
        <span class="contact-eyebrow">HUBUNGI KAMI</span>
        <h1>Kontak Resmi Hibrizi Store</h1>
        <!-- <p>
            Agar pertanyaan Anda lebih cepat ditangani, silakan hubungi admin sesuai kategori produk
            (<strong>iPhone</strong> atau <strong>Android</strong>).
        </p> -->
    </section>

    <section class="contact-cards" aria-label="Kontak berdasarkan kategori">
        <?php foreach ($contacts as $key => $contact): ?>
            <?php
                $isIphone = $key === 'iPhone';
                $waLink = hibrizi_whatsapp_url($contact['message'], $key);
                $iconClass = $isIphone ? 'bi-apple' : 'bi-android2';
                $cardClass = $isIphone ? 'is-iphone' : 'is-android';
            ?>
            <article class="contact-card <?= $cardClass ?>">
                <div class="contact-card-head">
                    <span class="contact-icon" aria-hidden="true">
                        <i class="bi <?= $iconClass ?>"></i>
                    </span>
                    <div>
                        <span class="contact-cat-label">Kategori <?= $e($contact['kategori']) ?></span>
                        <h2><?= $e($contact['title']) ?></h2>
                    </div>
                </div>

                <p class="contact-card-desc"><?= $e($contact['subtitle']) ?></p>

                <ul class="contact-highlights">
                    <?php foreach ($contact['highlights'] as $item): ?>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <?= $e($item) ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="contact-number-box">
                    <span class="contact-number-label">Nomor WhatsApp</span>
                    <strong class="contact-number"><?= $e($contact['display']) ?></strong>
                </div>

                <div class="contact-card-actions">
                    <a class="contact-wa-btn"
                       href="<?= $e($waLink) ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        Chat Admin <?= $e($contact['kategori']) ?>
                    </a>
                    <a class="contact-catalog-btn"
                       href="index.php?action=<?= $isIphone ? 'iphone' : 'android' ?>">
                        Lihat <?= $e($contact['kategori']) ?>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <!-- <section class="contact-banks" aria-label="Rekening pembayaran resmi">
        <div class="contact-section-head">
            <span class="contact-eyebrow">PEMBAYARAN RESMI</span>
            <h2>Nomor Rekening Sesuai Kategori</h2>
            <p>Pastikan Anda mentransfer ke rekening yang sesuai dengan kategori produk yang dipesan.</p>
        </div>

        <div class="contact-bank-grid">
            <?php foreach ($bankGroups as $catName => $accounts): ?>
                <?php $isIphone = $catName === 'iPhone'; ?>
                <div class="contact-bank-group <?= $isIphone ? 'is-iphone' : 'is-android' ?>">
                    <div class="contact-bank-group-head">
                        <i class="bi <?= $isIphone ? 'bi-apple' : 'bi-android2' ?>" aria-hidden="true"></i>
                        <h3>Rekening <?= $e($catName) ?></h3>
                        <span class="contact-bank-count"><?= count($accounts) ?> rekening</span>
                    </div>

                    <div class="contact-bank-items">
                        <?php foreach ($accounts as $acct): ?>
                            <?php $cleanNumber = preg_replace('/\D+/', '', (string) $acct['account']); ?>
                            <div class="contact-bank-card">
                                <div>
                                    <span class="contact-bank-name"><?= $e($acct['bank']) ?></span>
                                    <strong class="contact-bank-num"><?= $e($acct['account']) ?></strong>
                                    <span class="contact-bank-holder">a.n. <?= $e($acct['holder']) ?></span>
                                </div>
                                <button type="button"
                                        class="contact-copy-btn js-copy-account"
                                        data-number="<?= $e($cleanNumber) ?>">
                                    Salin
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section> -->

    <section class="contact-store-info" aria-label="Informasi toko">
        <div class="contact-info-item">
            <i class="bi bi-clock" aria-hidden="true"></i>
            <div>
                <h3>Jam Operasional</h3>
                <p><?= $e(HIBRIZI_STORE_HOURS) ?></p>
            </div>
        </div>
        <div class="contact-info-item">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            <div>
                <h3>Lokasi Toko</h3>
                <p><?= $e(HIBRIZI_STORE_ADDRESS) ?></p>
            </div>
        </div>
    </section>

</main>

<script>
(function () {
    document.querySelectorAll('.js-copy-account').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var num = btn.dataset.number || '';
            var markCopied = function () {
                btn.textContent = 'Tersalin \u2713';
                btn.classList.add('is-copied');
                setTimeout(function () {
                    btn.textContent = 'Salin';
                    btn.classList.remove('is-copied');
                }, 2000);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(num).then(markCopied);
            } else {
                var ta = document.createElement('textarea');
                ta.value = num;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); markCopied(); } catch (e) {}
                document.body.removeChild(ta);
            }
        });
    });
})();
</script>

<?php require_once APP_ROOT . '/App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
