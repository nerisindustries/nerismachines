<?php
require_once 'config.php';
exigir_cliente();
$stmt = db()->prepare('SELECT id,carro_nome,preco_registrado,status,criado_em FROM pedidos WHERE cliente_id = ? ORDER BY criado_em DESC');
$stmt->execute([$_SESSION['cliente_id']]);
$pedidos = $stmt->fetchAll();
$titulo = 'Meus Pedidos | Conexão Automotiva';
require 'includes/topo.php';
?>
<nav class="system-nav"><a class="system-brand" href="index.php">CONEXÃO AUTOMOTIVA</a><div><a href="index.php">GARAGEM</a><a href="sair.php">SAIR</a></div></nav>
<main class="system-wrap"><span class="system-kicker">ÁREA DO CLIENTE</span><h1 class="system-title">Meus pedidos.</h1>
<div class="system-card"><p>Olá, <?= e($_SESSION['cliente_nome'] ?? 'cliente') ?>. Aqui você acompanha suas solicitações.</p>
<?php if (!$pedidos): ?><p class="system-muted">Você ainda não possui pedidos.</p><?php else: ?>
<div style="overflow-x:auto"><table class="system-table"><thead><tr><th>Pedido</th><th>Veículo</th><th>Valor informado</th><th>Status</th><th>Data</th></tr></thead><tbody>
<?php foreach ($pedidos as $p): ?><tr><td>#<?= (int)$p['id'] ?></td><td><?= e($p['carro_nome']) ?></td><td><?= e(formatar_preco($p['preco_registrado'])) ?></td><td><span class="system-pill"><?= e(str_replace('_',' ',$p['status'])) ?></span></td><td><?= e(date('d/m/Y H:i',strtotime($p['criado_em']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div></main>
<?php require 'includes/rodape.php'; ?>
