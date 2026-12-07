<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'conexao_automotiva');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function cliente_logado(): bool {
    return isset($_SESSION['cliente_id']);
}

function admin_logado(): bool {
    return isset($_SESSION['admin_id']);
}

function exigir_cliente(): void {
    if (!cliente_logado()) {
        header('Location: login.php?voltar=' . urlencode($_SERVER['REQUEST_URI'] ?? 'meus-pedidos.php'));
        exit;
    }
}

function exigir_admin(): void {
    if (!admin_logado()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validar_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Solicitação inválida. Atualize a página e tente novamente.');
    }
}

function formatar_preco(?string $valor): string {
    if ($valor === null || $valor === '') return 'Consulte o preço';
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}
