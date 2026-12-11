


<footer class="footer">
    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-brand">
            <div class="footer-brand">
                Hibrizi <span>Store.</span>
            </div>
            <p>
                Temukan produk dan layanan terbaik kami.
                Terima kasih telah menjadi bagian dari perjalanan kami.
            </p>

            <div class="social-icons">

                <!-- WhatsApp -->
                <a href="https://wa.me/6281234567890" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <!-- TikTok -->
                <a href="https://www.tiktok.com/@username" target="_blank">
                    <i class="fa-brands fa-tiktok"></i>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/username" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>

            </div>
        </div>

        <!-- Links -->
        <div class="footer-links">
            <div>
                <h3>Menu</h3>
                <a href="index.php">Home</a>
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
    background: #fff;
    padding: 50px 8% 0;
    color: #222;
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

.footer-brand h2 {
    font-size: 24px;
    margin-bottom: 15px;
}

.footer-brand p {
    color: #777;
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
    background: #f2f5fa;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #222;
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
    color: #777;
    text-decoration: none;
    font-size: 14px;
    margin-bottom: 13px;
    transition: .3s;
}

.footer-links a:hover {
    color: #4169e1;
}

.footer-bottom {
    border-top: 1px solid #eee;
    padding: 22px 0;
    display: flex;
    justify-content: space-between;
    color: #888;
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

