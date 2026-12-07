<?php
require_once 'config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $nome = trim($_POST['nome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
        $erro = 'Preencha os dados corretamente. A senha deve ter pelo menos 8 caracteres.';
    } else {
        $busca = db()->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1');
        $busca->execute([$email]);
        $ja_existe = $busca->fetch();

        if ($ja_existe) {
            $erro = 'Este e-mail já possui cadastro.';
        } else {
            $senha_segura = password_hash($senha, PASSWORD_DEFAULT);

            $salva = db()->prepare('INSERT INTO clientes (nome, email, telefone, senha) VALUES (?, ?, ?, ?)');
            $salva->execute([$nome, $email, $telefone, $senha_segura]);

            session_regenerate_id(true);
            $_SESSION['cliente_id'] = (int) db()->lastInsertId();
            $_SESSION['cliente_nome'] = $nome;

            header('Location: meus-pedidos.php');
            exit;
        }
    }
}

$titulo = 'Cadastro | Conexão Automotiva';
require 'includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">CONEXÃO AUTOMOTIVA</a>
    <div>
        <a href="index.php">GARAGEM</a>
        <a href="login.php">ENTRAR</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:680px">
    <span class="system-kicker">NOVO CLIENTE</span>
    <h1 class="system-title">Crie seu acesso.</h1>
    
    <div class="system-card">
        <?php if ($erro != ''): ?>
            <div class="system-alert"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            
            <label>NOME COMPLETO</label>
            <input name="nome" required maxlength="120" autocomplete="name">
            
            <label>E-MAIL</label>
            <input type="email" name="email" required maxlength="160" autocomplete="email">
            
            <label>TELEFONE</label>
            <input name="telefone" maxlength="30" autocomplete="tel">
            
            <label>SENHA (MÍNIMO 8 CARACTERES)</label>
            <input type="password" name="senha" required minlength="8" autocomplete="new-password">
            
            <button class="system-button" type="submit">Criar cadastro</button>
        </form>
    </div>
</main>

<?php require 'includes/rodape.php'; ?>
