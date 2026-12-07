<?php
// Cabeçalho padrão com Bootstrap 5 e barra de navegação
$titulo_pagina  = $titulo_pagina ?? 'Sistema de Achados e Perdidos';
$pagina_atual   = basename($_SERVER['PHP_SELF']);
$usuario_header = function_exists('obter_usuario_logado') ? obter_usuario_logado() : null;
$flash_mensagem = function_exists('ler_mensagem') ? ler_mensagem() : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina) ?> - Achados e Perdidos</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- CSS customizado -->
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-box-seam-fill"></i>
            <span>Achados e Perdidos</span>
        </a>

        <?php if ($usuario_header !== null): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $pagina_atual === 'index.php' ? 'active fw-semibold' : '' ?>" href="index.php">
                            <i class="bi bi-list-ul me-1"></i>Objetos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pagina_atual === 'cadastrar.php' ? 'active fw-semibold' : '' ?>" href="cadastrar.php">
                            <i class="bi bi-plus-circle me-1"></i>Registrar Objeto
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 text-white">
                    <span class="small">
                        <i class="bi bi-person-circle me-1"></i>
                        Olá, <strong><?= e($usuario_header['nome']) ?></strong>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Sair
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash_mensagem !== null): ?>
        <div class="alert alert-<?= e($flash_mensagem['tipo']) ?> alert-dismissible fade show shadow-sm" role="alert">
            <?= e($flash_mensagem['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>
