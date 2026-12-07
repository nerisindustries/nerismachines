<?php
require_once '../config.php';
exigir_admin();

$id = (int) ($_GET['id'] ?? 0);

$busca = db()->prepare('SELECT nome FROM carros WHERE id = ?');
$busca->execute([$id]);
$carro = $busca->fetch();

if (!$carro) {
    exit('Veículo não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $desativa = db()->prepare('UPDATE carros SET ativo = 0 WHERE id = ?');
    $desativa->execute([$id]);

    header('Location: carros.php');
    exit;
}

$titulo = 'Desativar veículo';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="carros.php">CANCELAR</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:620px">
    <div class="system-card">
        <h1 class="system-title">Desativar veículo?</h1>
        <p><?= e($carro['nome']) ?></p>
        <p class="system-muted">O veículo será ocultado do sistema, mas os pedidos antigos serão preservados.</p>
        
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="system-button">Confirmar desativação</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
