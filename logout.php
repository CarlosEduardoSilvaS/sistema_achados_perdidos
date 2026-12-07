<?php
require_once __DIR__ . '/config/auth.php';

destruir_cookies_login();
definir_mensagem('info', 'Você saiu do sistema com segurança.');
header('Location: login.php');
exit;
