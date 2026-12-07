<?php
require_once __DIR__ . '/../config.php';
$titulo = $titulo ?? 'Conexão Automotiva';
$assetBase = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false ? '../assets/' : 'assets/';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e($assetBase) ?>css/sistema.css" rel="stylesheet">
</head>
<body class="system-page">
