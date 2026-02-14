<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Timesync Login</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/styleLogin.css') ?>" />
</head>
<body>
    <div class="login-container">
        <div class="title">
            <h1>T I M E S Y N C</h1>
            <p class="subtitle">SMART TIME SMOOTH FLOW</p>
        </div>

        <div class="login-box">
            <h2>Login Pengguna</h2>

            <!-- Tampilkan error jika ada -->
            <?php if (isset($error)): ?>
                <div class="error-message" style="color: red; margin-bottom: 10px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Ubah action agar kembali ke routing index.php -->
            <form action="index.php?page=login" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
