<?php
require_once '../config.php';
exigir_admin();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $nome = trim($_POST['nome'] ?? '');
    $slug = strtolower(trim($_POST['slug'] ?? ''));
    $preco = trim($_POST['preco'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($nome == '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
        $erro = 'Informe nome e slug usando apenas letras minúsculas, números e hífen.';
    } else {
        if ($preco == '') {
            $preco = null;
        }

        $salva = db()->prepare('INSERT INTO carros (nome, slug, preco, descricao, ativo) VALUES (?, ?, ?, ?, 1)');
        $salva->execute([$nome, $slug, $preco, $descricao]);

        header('Location: carros.php');
        exit;
    }
}

$titulo = 'Cadastrar veículo';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="carros.php">VOLTAR</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:760px">
    <h1 class="system-title">Novo veículo.</h1>
    
    <div class="system-card">
        <?php if ($erro != ''): ?>
            <div class="system-alert"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>NOME</label>
            <input name="nome" required>
            
            <label>SLUG (EX.: gtr)</label>
            <input name="slug" required>
            
            <label>PREÇO (DEIXE VAZIO PARA CONSULTAR)</label>
            <input type="number" step="0.01" min="0" name="preco">
            
            <label>DESCRIÇÃO</label>
            <textarea name="descricao"></textarea>
            
            <button class="system-button">Salvar veículo</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
