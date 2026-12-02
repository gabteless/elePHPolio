<?php
$titulo = $titulo ?? 'Início';
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | elePHPolio</title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            <span class="logo-fundo"><img src="assets/img/logo.svg" alt="Logo elePHPolio" width="30" height="30"></span>
            elePHPolio
        </a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link <?= $paginaAtual === 'index.php' ? 'active' : '' ?>" href="index.php">Livros</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $paginaAtual === 'relatorio.php' ? 'active' : '' ?>" href="relatorio.php">Relatório</a>
            </li>
        </ul>
    </div>
</nav>

<main class="container pb-5">
    <?php exibirMensagem(); ?>
