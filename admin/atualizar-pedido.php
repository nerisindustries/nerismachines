<?php
require_once '../config.php';
exigir_admin();

$id = (int) ($_GET['id'] ?? 0);

$busca = db()->prepare('SELECT p.*, c.nome AS cliente, c.email FROM pedidos p JOIN clientes c ON c.id = p.cliente_id WHERE p.id = ?');
$busca->execute([$id]);
$pedido = $busca->fetch();

if (!$pedido) {
    exit('Pedido não encontrado.');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();
    $status = $_POST['status'] ?? '';

    if ($status == 'pendente' || $status == 'em_negociacao' || $status == 'concluido' || $status == 'cancelado') {
        $atualiza = db()->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
        $atualiza->execute([$status, $id]);

        header('Location: pedidos.php');
        exit;
    } else {
        $erro = 'Status inválido.';
    }
}

$titulo = 'Atualizar pedido';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="pedidos.php">VOLTAR AOS PEDIDOS</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:760px">
    <h1 class="system-title">Pedido #<?= $pedido['id'] ?></h1>
    
    <div class="system-card">
        <p><strong>Cliente:</strong> <?= e($pedido['cliente']) ?> — <?= e($pedido['email']) ?></p>
        <p><strong>Veículo:</strong> <?= e($pedido['carro_nome']) ?></p>
        <p><strong>Telefone:</strong> <?= e($pedido['telefone']) ?></p>
        <p><strong>Observações:</strong> <?= nl2br(e($pedido['observacoes'])) ?></p>
        <p><strong>Valor:</strong> <?= e(formatar_preco($pedido['preco_registrado'])) ?></p>

        <?php if ($erro != ''): ?>
            <div class="system-alert"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>STATUS DO PEDIDO</label>
            <select name="status">
                <option value="pendente" <?php if ($pedido['status'] == 'pendente') echo 'selected'; ?>>Pendente</option>
                <option value="em_negociacao" <?php if ($pedido['status'] == 'em_negociacao') echo 'selected'; ?>>Em negociação</option>
                <option value="concluido" <?php if ($pedido['status'] == 'concluido') echo 'selected'; ?>>Concluído</option>
                <option value="cancelado" <?php if ($pedido['status'] == 'cancelado') echo 'selected'; ?>>Cancelado</option>
            </select>
            
            <button class="system-button">Atualizar status</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
