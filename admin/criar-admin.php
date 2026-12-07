<?php
require_once '../config.php';

$busca = db()->query('SELECT COUNT(*) FROM administradores');
$total = $busca->fetchColumn();

if ($total > 0) {
    exit('Já existe um administrador cadastrado. Apague este arquivo após a instalação.');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $nome = trim($_POST['nome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';

    if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 10) {
        $erro = 'Informe nome, e-mail válido e senha com pelo menos 10 caracteres.';
    } else {
        $senha_segura = password_hash($senha, PASSWORD_DEFAULT);

        $salva = db()->prepare('INSERT INTO administradores (nome, email, senha) VALUES (?, ?, ?)');
        $salva->execute([$nome, $email, $senha_segura]);

        exit('Administrador criado. Por segurança, exclua agora o arquivo admin/criar-admin.php e entre pelo admin/login.php.');
    }
}

$titulo = 'Configuração inicial | Conexão Automotiva';
require '../includes/topo.php';
?>

<main class="system-wrap" style="max-width:620px">
    <span class="system-kicker">CONFIGURAÇÃO INICIAL</span>
    <h1 class="system-title">Criar administrador.</h1>
    
    <div class="system-card">
        <?php if ($erro != ''): ?>
            <div class="system-alert"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>NOME</label>
            <input name="nome" required>
            
            <label>E-MAIL</label>
            <input type="email" name="email" required>
            
            <label>SENHA (MÍNIMO 10 CARACTERES)</label>
            <input type="password" name="senha" minlength="10" required>
            
            <button class="system-button" type="submit">Criar administrador</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
