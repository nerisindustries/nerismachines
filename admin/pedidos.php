<?php
require_once '../config.php';
exigir_admin();

$busca = db()->query('SELECT p.id, p.carro_nome, p.preco_registrado, p.status, p.telefone, p.criado_em, c.nome AS cliente, c.email FROM pedidos p JOIN clientes c ON c.id = p.cliente_id ORDER BY p.criado_em DESC');
$pedidos = $busca->fetchAll();

$titulo = 'Pedidos';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="index.php">INÍCIO</a>
        <a href="carros.php">VEÍCULOS</a>
        <a href="clientes.php">CLIENTES</a>
    </div>
</nav>

<main class="system-wrap">
    <span class="system-kicker">SOLICITAÇÕES DOS CLIENTES</span>
    <h1 class="system-title">Pedidos recebidos.</h1>
    
    <div class="system-card">
        <div style="overflow-x:auto">
            <table class="system-table">
                <thead>
                    <tr>
                        <th>Nº</th>
                        <th>Cliente</th>
                        <th>Veículo</th>
                        <th>Telefone</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                        <?php
                        $status_texto = str_replace('_', ' ', $pedido['status']);
                        $data_formatada = date('d/m/Y H:i', strtotime($pedido['criado_em']));
                        ?>
                        <tr>
                            <td>#<?= $pedido['id'] ?></td>
                            <td>
                                <?= e($pedido['cliente']) ?><br>
                                <small><?= e($pedido['email']) ?></small>
                            </td>
                            <td><?= e($pedido['carro_nome']) ?></td>
                            <td><?= e($pedido['telefone']) ?></td>
                            <td><?= e(formatar_preco($pedido['preco_registrado'])) ?></td>
                            <td><span class="system-pill"><?= e($status_texto) ?></span></td>
                            <td><?= e($data_formatada) ?></td>
                            <td><a class="system-link" href="atualizar-pedido.php?id=<?= $pedido['id'] ?>">Gerenciar</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
