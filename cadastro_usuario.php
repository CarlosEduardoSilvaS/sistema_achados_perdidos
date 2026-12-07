<?php
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/config/auth.php';

if (obter_usuario_logado() !== null) {
    header('Location: index.php');
    exit;
}

$erro  = '';
$nome  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = trim($_POST['nome'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $senha           = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um endereço de e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas informadas não conferem.';
    } else {
        // Verifica se o e-mail já está cadastrado
        $sql_check  = 'SELECT id FROM usuarios WHERE email = ? LIMIT 1';
        $stmt_check = mysqli_prepare($conexao, $sql_check);
        mysqli_stmt_bind_param($stmt_check, 's', $email);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $erro = 'Já existe um usuário cadastrado com este e-mail.';
            mysqli_stmt_close($stmt_check);
        } else {
            mysqli_stmt_close($stmt_check);

            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $sql_insert = 'INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)';
            $stmt       = mysqli_prepare($conexao, $sql_insert);
            mysqli_stmt_bind_param($stmt, 'sss', $nome, $email, $senha_hash);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                definir_mensagem('success', 'Conta criada com sucesso! Faça login para continuar.');
                header('Location: login.php');
                exit;
            } else {
                $erro = 'Não foi possível concluir o cadastro. Tente novamente.';
                mysqli_stmt_close($stmt);
            }
        }
    }
}

$titulo_pagina = 'Cadastro de Usuário';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div class="display-5 text-primary mb-2">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Criar Conta</h1>
                <p class="text-muted small mb-0">Cadastre um operador para acessar o sistema</p>
            </div>

            <?php if ($erro !== ''): ?>
                <div class="alert alert-danger py-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <?= e($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="cadastro_usuario.php" novalidate>
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nome"
                        name="nome"
                        value="<?= e($nome) ?>"
                        placeholder="Ex.: Emanuelle Silva"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        placeholder="seuemail@exemplo.com"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input
                        type="password"
                        class="form-control"
                        id="senha"
                        name="senha"
                        placeholder="Mínimo de 6 caracteres"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                    <input
                        type="password"
                        class="form-control"
                        id="confirmar_senha"
                        name="confirmar_senha"
                        placeholder="Repita a senha"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i>Cadastrar
                </button>
            </form>

            <hr class="my-4">

            <div class="text-center small">
                Já possui uma conta?
                <a href="login.php" class="text-decoration-none fw-semibold">Voltar para o login</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
