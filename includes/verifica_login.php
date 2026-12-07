<?php
// =========================================================================
// Proteção de área restrita via Cookies
// Inclua este arquivo no topo de qualquer página restrita.
// =========================================================================

require_once __DIR__ . '/../config/auth.php';

$usuario_logado = obter_usuario_logado();

if ($usuario_logado === null) {
    destruir_cookies_login();
    definir_mensagem('warning', 'Faça login para acessar o Sistema de Achados e Perdidos.');
    header('Location: login.php');
    exit;
}
