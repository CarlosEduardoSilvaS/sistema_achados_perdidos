<?php
// =========================================================================
// Configuração da conexão com o banco de dados MySQL (PHP Estruturado)
// =========================================================================

$host     = 'localhost';
$usuario  = 'root';
$senha    = ''; // No XAMPP padrão a senha do root é vazia
$banco    = 'achados_perdidos';

// Habilita relatório de erros estruturado do MySQLi
mysqli_report(MYSQLI_REPORT_OFF);

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die(
        'Erro ao conectar ao banco de dados MySQL: ' .
        htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8')
    );
}

// Garante suporte completo a acentos e emojis (UTF-8)
mysqli_set_charset($conexao, 'utf8mb4');
