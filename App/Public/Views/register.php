<?php


if (empty($_SESSION['register_token'])) {
    $_SESSION['register_token'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/App/Public/CSS/pages/register.css">

</head>
<body>

<div class="register-container">

    <h2>Buat Akun</h2>
    <p class="subtitle">Silakan isi data untuk membuat akun baru.</p>

    <form action="index.php?action=store-register" method="POST">


        <!-- pada baris value berfungsi untuk menampilkan nilai lama jika registrasi gagal dan mencegah XSS -->
        <input
            type="hidden"
            name="register_token"
            value="<?= htmlspecialchars($_SESSION['register_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <input
        

                    
            type="text"
            name="nama"
            placeholder="Nama lengkap"
            required
            value="<?= htmlspecialchars($_SESSION['old_register']['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
            value="<?= htmlspecialchars($_SESSION['old_register']['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <input
            type="password"
            name="confirm_password"
            placeholder="Konfirmasi password"
            required
        >

        <button type="submit">Daftar</button>

    </form>
    
    <!-- Menghapus data lama dari session setelah ditampilkan -->
    <?php
        unset($_SESSION['old_register']);
    ?>
    

    <!-- Menampilkan pesan registrasi jika ada -->
    <?php if (isset($_SESSION['register_message'])): ?>

    <p>
        <?= htmlspecialchars($_SESSION['register_message']) ?>
    </p>


    <?php
        unset($_SESSION['register_message']);
        unset($_SESSION['register_success']);
    ?>

    <?php endif; ?>

    <div class="login-link">
        Sudah punya akun?
        <a href="index.php?action=login">Login</a>
    </div>

</div>

</body>
</html>


