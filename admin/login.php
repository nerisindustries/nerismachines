<?php
require_once '../config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $busca = db()->prepare('SELECT id, nome, email, senha FROM administradores WHERE email = ? LIMIT 1');
    $busca->execute([$email]);
    $admin = $busca->fetch();

    if ($admin && password_verify($senha, $admin['senha'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];

        header('Location: index.php');
        exit;
    } else {
        $erro = 'Credenciais inválidas.';
    }
}

$titulo = 'Acesso administrativo | Conexão Automotiva';
require '../includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="../index.php">CONEXÃO AUTOMOTIVA</a>
    <div>
        <a href="../index.php">VOLTAR AO SITE</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:620px">
    <span class="system-kicker">ACESSO RESTRITO</span>
    <h1 class="system-title">Painel administrativo.</h1>
    
    <div class="system-card">
        <?php if ($erro != ''): ?>
            <div class="system-alert"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>E-MAIL ADMINISTRATIVO</label>
            <input type="email" name="email" required>
            
            <label>SENHA</label>
            <input type="password" name="senha" required>
            
            <button class="system-button" type="submit">Entrar no painel</button>
        </form>
    </div>
</main>

<?php require '../includes/rodape.php'; ?>
