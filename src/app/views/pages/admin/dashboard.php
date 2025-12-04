<?php include VIEWS_PATH . '/layouts/header.php'; ?>

<h1 style="text-align:center;margin-top:50px;">Bem-vindo, <?= $admin ?>!</h1>
<p style="text-align:center;">Você está na área administrativa.</p>

<p style="text-align:center;margin-top:20px;">
    <a href="<?= BASE_URL ?>/?page=login&action=logout">Sair</a>
</p>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
