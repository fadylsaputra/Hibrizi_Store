


<?php require_once APP_ROOT . '/App/Config/SiteConfig.php'; ?>
<footer class="footer">
    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-brand">
            <a class="footer-logo" href="index.php?action=beranda" aria-label="Hibrizi Store - Beranda"><img src="/App/Images/logo-hibrizi.webp" alt="Hibrizi Store" onerror="this.onerror=null;this.src='/App/Images/logo-hibrizi.png'"></a>
            <p>
                Temukan produk dan layanan terbaik kami.
                Terima kasih telah menjadi bagian dari perjalanan kami.
            </p>

            <div class="social-icons">

                <!-- WhatsApp -->
                <a href="<?= htmlspecialchars(hibrizi_whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Hibrizi Store">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <!-- TikTok -->
                <a href="https://www.tiktok.com/@rezkyputrixhibrizi?_r=1&_t=ZS-9Cg9s6dS68l" target="_blank">
                    <i class="fa-brands fa-tiktok"></i>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/hibrizistore?evlk=enI1anc2MHVvbXI2&utm_source=qr" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>

            </div>
        </div>

        <!-- Links -->
        <div class="footer-links">
            <div>
                <h3>Menu</h3>
                <a href="index.php">Beranda</a>
                <a href="index.php?action=iphone">iPhone</a>
                <a href="index.php?action=android">Android</a>
                <a href="index.php?action=contact">Kontak</a>
            </div>
            <div>
                <h3>Kontak Kategori</h3>
                <a href="<?= htmlspecialchars(hibrizi_whatsapp_url('Halo Admin iPhone Hibrizi Store, saya ingin bertanya.', 'iPhone'), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">WhatsApp iPhone</a>
                <a href="<?= htmlspecialchars(hibrizi_whatsapp_url('Halo Admin Android Hibrizi Store, saya ingin bertanya.', 'Android'), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">WhatsApp Android</a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="footer-copyright">
            &copy; <?= date('Y') ?> Hibrizi Store.
            Semua hak dilindungi.
        </div>
    </div>
</footer>

<!-- Font Awesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
.footer {
    background: #123f8c;
    padding: 50px 8% 0;
    color: #fff;
    font-family: Arial, sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    gap: 50px;
    padding-bottom: 40px;
}

.footer-brand {
    max-width: 300px;
}

.footer-logo { display:inline-flex; align-items:center; margin-bottom:14px; }
.footer-logo img { width:150px; height:90px; object-fit:contain; }
.footer-brand h2 {
    font-size: 24px;
    margin-bottom: 15px;
}

.footer-brand p {
    color: #dbe7ff;
    font-size: 14px;
    line-height: 1.8;
}

.social-icons {
    display: flex;
    gap: 15px;
    margin-top: 22px;
}

.social-icons a {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,.14);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
    font-size: 18px;
    text-decoration: none;
    transition: .3s;
}

.social-icons a:hover {
    background: #4169e1;
    color: white;
    transform: translateY(-4px);
}

.footer-links {
    display: flex;
    gap: 80px;
}

.footer-links h3 {
    font-size: 16px;
    margin-bottom: 20px;
}

.footer-links a {
    display: block;
    color: #dbe7ff;
    text-decoration: none;
    font-size: 14px;
    margin-bottom: 13px;
    transition: .3s;
}

.footer-links a:hover {
    color: #4169e1;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,.22);
    padding: 22px 0;
    display: flex;
    justify-content: space-between;
    color: #dbe7ff;
    font-size: 13px;
}

.footer-bottom p {
    margin: 0;
}

@media (max-width: 600px) {
    .footer {
        padding: 40px 6% 0;
    }

    .footer-container {
        flex-direction: column;
        gap: 35px;
    }

    .footer-links {
        gap: 45px;
        flex-wrap: wrap;
    }

    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
}
</style>



<?php
require_once APP_ROOT . '/App/Config/SiteConfig.php';
$waUrl = hibrizi_whatsapp_url(
    isset($waMessage) ? (string) $waMessage : null,
    isset($waKategori) ? (string) $waKategori : null
);
?>
<link rel="stylesheet" href="/App/Public/CSS/pages/whatsapp-float.css?v=1">
<a class="wa-float"
   href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat via WhatsApp">
    <svg class="wa-float-icon" viewBox="0 0 32 32" width="30" height="30" fill="currentColor" aria-hidden="true">
        <path d="M16.04 3C9.4 3 4 8.4 4 15.03c0 2.12.55 4.19 1.6 6.01L4 29l8.14-1.56a12 12 0 0 0 3.9.65h.01C22.7 28.09 28 22.7 28 16.06 28 9.4 22.68 3 16.04 3zm0 22.07h-.01a9.96 9.96 0 0 1-5.08-1.39l-.36-.22-4.83.93.98-4.7-.24-.38a9.93 9.93 0 0 1-1.53-5.28c0-5.5 4.48-9.97 9.99-9.97 2.66 0 5.17 1.04 7.05 2.92a9.9 9.9 0 0 1 2.92 7.06c0 5.5-4.49 9.03-8.89 9.03zm5.47-7.46c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.4-1.49-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>
    </svg>
    <span class="wa-float-label">Chat WhatsApp</span>
</a>
