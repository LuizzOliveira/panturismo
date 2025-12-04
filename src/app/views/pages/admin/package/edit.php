<?php include VIEWS_PATH . '/layouts/header.php'; ?>

<h1>Editar Pacote</h1>

<form action="<?= BASE_URL ?>/?page=admin_packages&action=update&id=<?= $package['id']; ?>" method="POST">
    <label>Nome</label>
    <input type="text" name="name" value="<?= htmlspecialchars($package['name']); ?>" required>

    <label>Descrição</label>
    <textarea name="description" required><?= htmlspecialchars($package['description']); ?></textarea>

    <label>Duração</label>
    <input type="number" name="duration" value="<?= $package['duration']; ?>" required>

    <label>Preço</label>
    <input type="number" name="price" step="0.01" value="<?= $package['price']; ?>" required>

    <label>Inclui</label>
    <?php foreach ($includes as $inc): ?>
        <input type="text" name="includes[]" value="<?= htmlspecialchars($inc['item']); ?>">
    <?php endforeach; ?>
    <input type="text" name="includes[]" placeholder="Adicionar novo item">

    <button type="submit">Atualizar</button>
</form>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
