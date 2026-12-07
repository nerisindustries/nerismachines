<?php
require_once 'config.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $stmt = db()->prepare('SELECT id, nome, email, senha FROM clientes WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $cliente = $stmt->fetch();
    if ($cliente && password_verify($senha, $cliente['senha'])) {
        session_regenerate_id(true);
        $_SESSION['cliente_id'] = (int)$cliente['id'];
        $_SESSION['cliente_nome'] = $cliente['nome'];
        $voltar = $_GET['voltar'] ?? 'meus-pedidos.php';
        if (!preg_match('/^[a-zA-Z0-9_?=&.\\/-]+$/', $voltar) || str_starts_with($voltar, '//')) $voltar = 'meus-pedidos.php';
        header('Location: ' . $voltar);
        exit;
    }
    $erro = 'E-mail ou senha incorretos.';
}
$titulo = 'Área do Cliente | Conexão Automotiva';
require 'includes/topo.php';
?>
<nav class="system-nav"><a class="system-brand" href="index.php">CONEXÃO AUTOMOTIVA</a><div><a href="index.php">VOLTAR À GARAGEM</a><a href="cadastro.php">CRIAR CONTA</a></div></nav>
<main class="system-wrap" style="max-width:620px">
<span class="system-kicker">ACESSO DO CLIENTE</span><h1 class="system-title">Entre na sua conta.</h1>
<div class="system-card">
<?php if ($erro): ?><div class="system-alert"><?= e($erro) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>E-MAIL</label><input type="email" name="email" required autocomplete="email">
<label>SENHA</label><input type="password" name="senha" required autocomplete="current-password">
<button class="system-button" type="submit">Entrar</button>
</form>
<p class="system-muted">Ainda não tem cadastro? <a class="system-link" href="cadastro.php">Criar conta</a></p>
<p class="system-muted">Acesso administrativo: <a class="system-link" href="admin/login.php">painel do administrador</a></p>
</div></main>
<?php require 'includes/rodape.php'; ?>
