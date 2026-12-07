<?php
// =========================================================================
// Funções auxiliares de autenticação baseada em Cookies
// =========================================================================

// Chave secreta usada para assinar o cookie de autenticação (evita falsificação)
define('AUTH_SECRET_KEY', 'achados_perdidos_ifnmg_chave_secreta_2026');

// Duração padrão dos cookies (em segundos)
define('COOKIE_DURACAO_PADRAO', 60 * 60 * 2);       // 2 horas
define('COOKIE_DURACAO_LEMBRAR', 60 * 60 * 24 * 7); // 7 dias

/**
 * Gera uma assinatura HMAC para validar a integridade dos cookies.
 */
function gerar_token_cookie($id, $email) {
    return hash_hmac('sha256', $id . '|' . $email, AUTH_SECRET_KEY);
}

/**
 * Cria os cookies de autenticação do usuário logado.
 */
function criar_cookies_login($usuario, $lembrar = false) {
    $expiracao = time() + ($lembrar ? COOKIE_DURACAO_LEMBRAR : COOKIE_DURACAO_PADRAO);
    $token     = gerar_token_cookie($usuario['id'], $usuario['email']);

    $opcoes = [
        'expires'  => $expiracao,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    setcookie('ap_usuario_id', (string) $usuario['id'], $opcoes);
    setcookie('ap_usuario_nome', $usuario['nome'], $opcoes);
    setcookie('ap_usuario_email', $usuario['email'], $opcoes);
    setcookie('ap_usuario_token', $token, $opcoes);
}

/**
 * Remove todos os cookies de autenticação (logout).
 */
function destruir_cookies_login() {
    $opcoes = [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    setcookie('ap_usuario_id', '', $opcoes);
    setcookie('ap_usuario_nome', '', $opcoes);
    setcookie('ap_usuario_email', '', $opcoes);
    setcookie('ap_usuario_token', '', $opcoes);
}

/**
 * Verifica se o usuário possui cookies válidos e retorna seus dados.
 * Retorna array com dados do usuário ou null se não autenticado.
 */
function obter_usuario_logado() {
    if (
        empty($_COOKIE['ap_usuario_id']) ||
        empty($_COOKIE['ap_usuario_nome']) ||
        empty($_COOKIE['ap_usuario_email']) ||
        empty($_COOKIE['ap_usuario_token'])
    ) {
        return null;
    }

    $id    = (int) $_COOKIE['ap_usuario_id'];
    $nome  = $_COOKIE['ap_usuario_nome'];
    $email = $_COOKIE['ap_usuario_email'];
    $token = $_COOKIE['ap_usuario_token'];

    $token_esperado = gerar_token_cookie($id, $email);

    if (!hash_equals($token_esperado, $token)) {
        return null;
    }

    return [
        'id'    => $id,
        'nome'  => $nome,
        'email' => $email,
    ];
}

/**
 * Define uma mensagem temporária (flash) via cookie para exibir após redirecionamentos.
 */
function definir_mensagem($tipo, $texto) {
    $opcoes = [
        'expires'  => time() + 60,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    setcookie('ap_flash_tipo', $tipo, $opcoes);
    setcookie('ap_flash_texto', $texto, $opcoes);
}

/**
 * Lê e remove a mensagem temporária (flash) dos cookies.
 */
function ler_mensagem() {
    if (empty($_COOKIE['ap_flash_texto'])) {
        return null;
    }

    $mensagem = [
        'tipo'  => $_COOKIE['ap_flash_tipo'] ?? 'info',
        'texto' => $_COOKIE['ap_flash_texto'],
    ];

    $opcoes = [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    setcookie('ap_flash_tipo', '', $opcoes);
    setcookie('ap_flash_texto', '', $opcoes);

    return $mensagem;
}

/**
 * Escapa texto para exibição segura no HTML (proteção contra XSS).
 */
function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
