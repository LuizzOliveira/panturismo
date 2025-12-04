<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login Admin - Panturismo</title>
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/admin/login.css">
</head>

<body class="login-body">

    <div class="login-box">
        <h2>LOGIN</h2>

        <?php if (isset($_SESSION['admin_error'])): ?>
            <div class="login-error"><?= $_SESSION['admin_error'];
            unset($_SESSION['admin_error']); ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/public/index.php?page=pacotes&action=personalizados" method="POST">
            <label>Usuário</label>
            <input type="text" name="user" required>

            <label>Senha</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>

    </div>

</body>

</html>