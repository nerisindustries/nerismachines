<?php
require_once '../config.php';
exigir_admin();

$busca = db()->query('SELECT c.id, c.nome, c.email, c.telefone, c.criado_em, COUNT(p.id) AS total_pedidos FROM clientes c LEFT JOIN pedidos p ON p.cliente_id = c.id GROUP BY c.id ORDER BY c.criado_em DESC');
$clientes = $busca->fetchAll();

$titulo = 'Clientes';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="index.php">INÍCIO</a>
        <a href="pedidos.php">PEDIDOS</a>
    </div>
</nav>

<main class="system-wrap">
    <h1 class="system-title">Clientes cadastrados.</h1>
    
    <div class="system-card">
        <div style="overflow-x:auto">
            <table class="system-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Pedidos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= e($cliente['nome']) ?></td>
                            <td><?= e($cliente['email']) ?></td>
                            <td><?= e($cliente['telefone']) ?></td>
                            <td><?= $cliente['total_pedidos'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
