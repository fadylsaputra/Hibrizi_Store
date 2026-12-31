<?php
/**
 * Pembuka halaman admin: doctype, viewport (penting agar tampil responsif di HP),
 * stylesheet, dan <body>. Set $adminTitle sebelum meng-include file ini.
 */
$adminTitle = $adminTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($adminTitle) ?> - Admin Hibrizi Store</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/App/Public/CSS/style.css?v=4">
<?php foreach (($adminExtraCss ?? []) as $adminCss): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($adminCss, ENT_QUOTES, 'UTF-8') ?>">
<?php endforeach; ?>
    <link rel="stylesheet" href="/App/Public/CSS/pages/admin-mobile.css?v=1">
</head>
<body class="admin-page">
