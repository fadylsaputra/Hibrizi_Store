<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/App/Public/CSS/pages/login.css">
    <link rel="stylesheet" href="/App/Public/CSS/10-premium-theme.css?v=2">
</head>
<body>

<div class="login-container">

    <h2>Masuk</h2>
    <p class="subtitle">
        <?php
            $loginNotice = (string) ($_SESSION['login_notice'] ?? '');
            unset($_SESSION['login_notice']);
        ?>
        <?= htmlspecialchars($loginNotice !== ''
            ? $loginNotice
            : (isset($_SESSION['redirect_after_login'])
                ? 'Silakan login atau daftar terlebih dahulu untuk membuat pesanan.'
                : 'Silakan login untuk melanjutkan ke Hibrizi Store.')) ?>
    </p>

    <form id="loginForm">

        <input type="email" id="email" placeholder="Email" required autocomplete="username">

        <input type="password" id="password" placeholder="Password" required autocomplete="current-password">

        <button type="submit" id="submitBtn">Login</button>

    </form>

    <p id="message"></p>

    <div class="register-link">
        Belum punya akun?
        <a href="index.php?action=register">Daftar</a>
    </div>

</div>

<script>
    const form = document.getElementById('loginForm');
    const message = document.getElementById('message');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        message.className = '';
        message.textContent = '';
        submitBtn.disabled = true;

        try {
            const response = await fetch('index.php?action=authenticate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value
                })
            });

            const result = await response.json();

            message.textContent = result.message;

            if (result.success) {
                message.className = 'success';

                // Admin diarahkan ke dashboard, pelanggan ke beranda
                const target = result.redirect
                    ? result.redirect
                    : 'index.php?action=' + (result.user.role === 'admin' ? 'dashboard' : 'beranda');

                setTimeout(() => {
                    window.location.href = target;
                }, 600);
            } else {
                message.className = 'error';
                submitBtn.disabled = false;
            }
        } catch (error) {
            message.className = 'error';
            message.textContent = 'Tidak dapat terhubung ke server.';
            submitBtn.disabled = false;
        }
    });
</script>

</body>
</html>
