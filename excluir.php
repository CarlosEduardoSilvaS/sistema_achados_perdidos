<?php
require_once __DIR__ . '/includes/verifica_login.php';
require_once __DIR__ . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    definir_mensagem('danger', 'Registro inválido para exclusão.');
    header('Location: index.php');
    exit;
}

$sql  = 'DELETE FROM objetos WHERE id = ?';
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    definir_mensagem('success', 'Registro excluído com sucesso.');
} else {
    definir_mensagem('warning', 'Registro não encontrado ou já excluído.');
}

mysqli_stmt_close($stmt);
header('Location: index.php');
exit;
