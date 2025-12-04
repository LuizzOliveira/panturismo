<?php include VIEWS_PATH . '/layouts/header.php'; ?>

<h1>Adicionar Novo Pacote</h1>

<form action="<?= BASE_URL ?>/?page=admin_packages&action=store" method="POST">
    <label>Nome</label>
    <input type="text" name="name" required>

    <label>Descrição</label>
    <textarea name="description" required></textarea>

    <label>Duração</label>
    <input type="number" name="duration" required>

    <label>Preço</label>
    <input type="number" name="price" step="0.01" required>

    <label>Inclui</label>
    <input type="text" name="includes[]" placeholder="Digite um item">
    <button type="submit">Salvar</button>
</form>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
