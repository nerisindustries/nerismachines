<?php
require_once 'config.php';
exigir_cliente();

$slug_bruto = $_GET['carro'] ?? $_POST['carro'] ?? '';
$slug = preg_replace('/[^a-z0-9_-]/i', '', $slug_bruto);

$busca_carro = db()->prepare('SELECT * FROM carros WHERE slug = ? AND ativo = 1 LIMIT 1');
$busca_carro->execute([$slug]);
$carro = $busca_carro->fetch();

if (!$carro) {
    http_response_code(404);
    exit('Veículo não encontrado ou indisponível.');
}

$cliente_id = $_SESSION['cliente_id'];

$busca_cliente = db()->prepare('SELECT nome, email, telefone FROM clientes WHERE id = ?');
$busca_cliente->execute([$cliente_id]);
$cliente = $busca_cliente->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validar_csrf();

    $telefone = trim($_POST['telefone'] ?? '');
    $observacoes = trim($_POST['observacoes'] ?? '');

    if ($carro['preco'] != null) {
        $preco = (float) $carro['preco'];
    } else {
        $preco = null;
    }

    $salva = db()->prepare("INSERT INTO pedidos (cliente_id, carro_id, carro_nome, preco_registrado, telefone, observacoes, status) VALUES (?, ?, ?, ?, ?, ?, 'pendente')");
    $salva->execute([$cliente_id, $carro['id'], $carro['nome'], $preco, $telefone, $observacoes]);

    $pedido_id = db()->lastInsertId();

    header('Location: pedido-confirmado.php?id=' . $pedido_id);
    exit;
}

$titulo = 'Solicitação de Pedido | Conexão Automotiva';
require 'includes/topo.php';
?>

<nav class="system-nav">
    <a class="system-brand" href="index.php">CONEXÃO AUTOMOTIVA</a>
    <div>
        <a href="meus-pedidos.php">MEUS PEDIDOS</a>
        <a href="sair.php">SAIR</a>
    </div>
</nav>

<main class="system-wrap" style="max-width:820px">
    <span class="system-kicker">SOLICITAÇÃO DE PEDIDO</span>
    <h1 class="system-title">Confirme seu interesse.</h1>
    
    <div class="system-card">
        <div class="system-grid">
            <div>
                <p class="system-kicker">VEÍCULO SELECIONADO</p>
                <h2 style="font-family:Cinzel,serif"><?= e($carro['nome']) ?></h2>
                <p class="system-muted">Valor informado: <strong><?= e(formatar_preco($carro['preco'])) ?></strong></p>
            </div>
            
            <div>
                <p class="system-kicker">DADOS DO CLIENTE</p>
                <p><?= e($cliente['nome']) ?><br><?= e($cliente['email']) ?></p>
            </div>
        </div>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="carro" value="<?= e($slug) ?>">
            
            <label>TELEFONE PARA CONTATO</label>
            <input name="telefone" value="<?= e($cliente['telefone']) ?>" required maxlength="30">
            
            <label>OBSERVAÇÕES (OPCIONAL)</label>
            <textarea name="observacoes" maxlength="1500" placeholder="Escreva dúvidas ou informações para a equipe."></textarea>
            
            <p class="system-muted">Esta etapa não realiza pagamento. Ao confirmar, será criado um pedido com status <strong>Pendente</strong>. A equipe entrará em contato para continuar a negociação.</p>
            
            <button class="system-button" type="submit">Confirmar solicitação</button>
        </form>
    </div>
</main>

<?php require 'includes/rodape.php'; ?>
