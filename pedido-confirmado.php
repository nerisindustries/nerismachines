<?php
require_once 'config.php';
exigir_cliente();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT id,carro_nome,status,criado_em FROM pedidos WHERE id = ? AND cliente_id = ?');
$stmt->execute([$id,$_SESSION['cliente_id']]);
$pedido = $stmt->fetch();
if (!$pedido) { http_response_code(404); exit('Pedido não encontrado.'); }
$titulo = 'Solicitação registrada | Conexão Automotiva';
require 'includes/topo.php';
?>
<nav class="system-nav"><a class="system-brand" href="index.php">CONEXÃO AUTOMOTIVA</a><div><a href="meus-pedidos.php">MEUS PEDIDOS</a></div></nav>
<main class="system-wrap" style="max-width:700px"><div class="system-card">
<span class="system-kicker">SOLICITAÇÃO REGISTRADA</span><h1 class="system-title">Recebemos seu pedido.</h1>
<p>O interesse no veículo <strong><?= e($pedido['carro_nome']) ?></strong> foi registrado.</p>
<p class="system-muted">Número do pedido: #<?= (int)$pedido['id'] ?><br>Status: <span class="system-pill">Pendente</span></p>
<p class="system-muted">Não houve pagamento online. A equipe da Conexão Automotiva entrará em contato para dar continuidade.</p>
<a class="system-button" href="meus-pedidos.php">Acompanhar pedido</a>
</div></main>
<?php require 'includes/rodape.php'; ?>
