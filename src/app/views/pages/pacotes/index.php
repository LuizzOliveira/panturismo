<?php include VIEWS_PATH . "/layouts/header.php"; ?>

<h1 class="title">Administrar Pacote</h1>

<a href="<?php echo url('admin/packages/create'); ?>" class="btn btn-primary">+ Adicionar Pacote</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Duração</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($packages as $p): ?>
            <tr>
                <td><?= $p['id']; ?></td>
                <td><?= $p['name']; ?></td>
                <td><?= $p['duration']; ?></td>
                <td><?= number_format($p['price'], 2, ',', '.'); ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/public/index.php?page=admin_packages&action=edit&id=<?= $p['id']; ?>"
                        class="btn btn-warning">Editar</a>
                    <a href="<?= BASE_URL ?>/public/index.php?page=admin_packages&action=delete&id=<?= $p['id']; ?>"
                        class="btn btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                </td>


            </tr>
        <?php endforeach; ?>

    </tbody>
</table>