<?php
require_once '../config.php';
exigir_admin();

$id = (int) ($_GET['id'] ?? 0);

$busca = db()->prepare('SELECT * FROM carros WHERE id = ?');
$busca->execute([$id]);
$carro = $busca->fetch();

if (!$carro) {
    exit('Veículo não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $nome = trim($_POST['nome'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($preco == '') {
        $preco = null;
    }

    if (isset($_POST['ativo'])) {
        $ativo = 1;
    } else {
        $ativo = 0;
    }

    $atualiza = db()->prepare('UPDATE carros SET nome = ?, preco = ?, descricao = ?, ativo = ? WHERE id = ?');
    $atualiza->execute([$nome, $preco, $descricao, $ativo, $id]);

    header('Location: carros.php');
    exit;
}

$titulo = 'Editar veículo';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">PAINEL CONEXÃO</a>
    <div>
        <a href="carros.php">VOLTAR</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:760px">
    <h1 class="system-title">Editar veículo.</h1>
    
    <div class="system-card">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>NOME</label>
            <input name="nome" value="<?= e($carro['nome']) ?>" required>
            
            <label>PREÇO</label>
            <input type="number" step="0.01" min="0" name="preco" value="<?= e((string) $carro['preco']) ?>">
            
            <label>DESCRIÇÃO</label>
            <textarea name="descricao"><?= e($carro['descricao']) ?></textarea>
            
            <label>
                <input type="checkbox" name="ativo" value="1" <?php if ($carro['ativo'] == 1) echo 'checked'; ?> style="width:auto"> 
                Veículo ativo no sistema
            </label>
            
            <button class="system-button">Salvar alterações</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
