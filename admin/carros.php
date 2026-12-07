<?php
require_once '../config.php';
exigir_admin();

$busca = db()->query('SELECT id, nome, slug, preco, ativo FROM carros ORDER BY nome');
$carros = $busca->fetchAll();

$titulo = 'Veículos | Painel';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="index.php">INÍCIO</a>
        <a href="pedidos.php">PEDIDOS</a>
        <a href="sair.php">SAIR</a>
    </div>
</nav>

<main class="system-wrap">
    <span class="system-kicker">CATÁLOGO</span>
    <h1 class="system-title">Veículos cadastrados.</h1>
    
    <div class="system-card">
        <a class="system-button" href="cadastrar-carro.php">Cadastrar veículo</a>
        
        <div style="overflow-x:auto">
            <table class="system-table">
                <thead>
                    <tr>
                        <th>Veículo</th>
                        <th>Slug</th>
                        <th>Preço</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carros as $carro): ?>
                        <tr>
                            <td><?= e($carro['nome']) ?></td>
                            <td><?= e($carro['slug']) ?></td>
                            <td><?= e(formatar_preco($carro['preco'])) ?></td>
                            <td>
                                <?php
                                if ($carro['ativo'] == 1) {
                                    echo 'Ativo';
                                } else {
                                    echo 'Inativo';
                                }
                                ?>
                            </td>
                            <td>
                                <a class="system-link" href="editar-carro.php?id=<?= $carro['id'] ?>">Editar</a> | 
                                <a class="system-link" href="excluir-carro.php?id=<?= $carro['id'] ?>">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
