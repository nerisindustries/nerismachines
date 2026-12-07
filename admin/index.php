<?php
require_once '../config.php';
exigir_admin();

$busca_carros = db()->query('SELECT COUNT(*) FROM carros');
$total_carros = $busca_carros->fetchColumn();

$busca_clientes = db()->query('SELECT COUNT(*) FROM clientes');
$total_clientes = $busca_clientes->fetchColumn();

$busca_pedidos = db()->query('SELECT COUNT(*) FROM pedidos');
$total_pedidos = $busca_pedidos->fetchColumn();

$busca_pendentes = db()->query("SELECT COUNT(*) FROM pedidos WHERE status = 'pendente'");
$pendentes = $busca_pendentes->fetchColumn();

$titulo = 'Painel | Conexão Automotiva';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="../index.php">CONEXÃO AUTOMOTIVA</a>
    <div>
        <a href="carros.php">VEÍCULOS</a>
        <a href="clientes.php">CLIENTES</a>
        <a href="pedidos.php">PEDIDOS</a>
        <a href="sair.php">SAIR</a>
    </div>
</nav>

<main class="system-wrap">
    <span class="system-kicker">GESTÃO DO SITE</span>
    <h1 class="system-title">Painel administrativo.</h1>
    
    <div class="system-grid">
        <div class="system-card">
            <span class="system-kicker">VEÍCULOS</span>
            <h2 class="system-title"><?= $total_carros ?></h2>
            <a class="system-link" href="carros.php">Gerenciar veículos ↗</a>
        </div>
        
        <div class="system-card">
            <span class="system-kicker">CLIENTES</span>
            <h2 class="system-title"><?= $total_clientes ?></h2>
            <a class="system-link" href="clientes.php">Ver clientes ↗</a>
        </div>
        
        <div class="system-card">
            <span class="system-kicker">PEDIDOS</span>
            <h2 class="system-title"><?= $total_pedidos ?></h2>
            <p class="system-muted"><?= $pendentes ?> pendente(s)</p>
            <a class="system-link" href="pedidos.php">Acompanhar pedidos ↗</a>
        </div>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
