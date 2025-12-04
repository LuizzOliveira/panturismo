<?php include VIEWS_PATH . '/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <h1>Os Melhores Pacotes</h1>
        <p>Escolha o pacote perfeito para sua aventura</p>
    </div>
</section>

<!-- Conteúdo Principal -->
<section class="packages-content">
    <div class="container">
        <div class="packages-list">
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $package): ?>
                    <div class="package-detail-card">

                        <!-- Cabeçalho -->
                        <div class="package-header">
                            <h3><?= htmlspecialchars($package['name']) ?></h3>
                            <span class="duration">
                                <i class="fas fa-calendar"></i>
                                <?= htmlspecialchars($package['duration']) ?>
                            </span>
                        </div>

                        <!-- Descrição -->
                        <p class="package-description">
                            <?= nl2br(htmlspecialchars($package['description'])) ?>
                        </p>
                        
                        <!-- Itens incluídos -->
                        <div class="package-includes">
                            <h4>O que está incluído:</h4>
                            <ul>
                                <?php if (!empty($package['includes'])): ?>
                                    <?php foreach ($package['includes'] as $item): ?>
                                        <li>
                                            <i class="fas fa-check"></i>
                                            <?= htmlspecialchars($item) ?>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li>Nenhum item cadastrado.</li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <!-- Rodapé -->
                        <div class="package-footer">
                            <span class="price"><?= htmlspecialchars($package['price']) ?></span>
                            <button class="btn btn-primary"
                                onclick="alert('Funcionalidade de reserva em desenvolvimento')">
                                Reservar Agora
                            </button>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum pacote encontrado.</p>
            <?php endif; ?>
        </div>

        <!-- Seção de Comparação -->
        <?php if (!empty($packages)): ?>
            <section class="comparison-section">
                <h2>Comparação de Pacotes</h2>
                <div class="comparison-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Pacote</th>
                                <th>Duração</th>
                                <th>Preço</th>
                                <th>Hospedagem</th>
                                <th>Refeições</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($packages as $package): ?>
                                <tr>
                                    <td><?= htmlspecialchars($package['name']) ?></td>
                                    <td><?= htmlspecialchars($package['duration']) ?></td>
                                    <td><?= htmlspecialchars($package['price']) ?></td>
                                    <td><i class="fas fa-check"></i></td>
                                    <td><i class="fas fa-check"></i></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

    </div>
</section>

