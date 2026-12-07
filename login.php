<?php
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/config/auth.php';

// Se já estiver logado via cookie válido, redireciona para a área restrita
if (obter_usuario_logado() !== null) {
    header('Location: index.php');
    exit;
}

$erro  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim($_POST['email'] ?? '');
    $senha   = $_POST['senha'] ?? '';
    $lembrar = isset($_POST['lembrar']);

    if ($email === '' || $senha === '') {
        $erro = 'Preencha o e-mail e a senha para entrar.';
    } else {
        $sql  = 'SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1';
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $usuario   = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($stmt);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            criar_cookies_login($usuario, $lembrar);
            definir_mensagem('success', 'Bem-vindo(a), ' . $usuario['nome'] . '!');
            header('Location: index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}

$titulo_pagina = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div class="display-5 text-primary mb-2">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Acesso Restrito</h1>
                <p class="text-muted small mb-0">Entre com sua conta para gerenciar os objetos encontrados</p>
            </div>

            <?php if ($erro !== ''): ?>
                <div class="alert alert-danger py-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <?= e($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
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
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input
                        type="password"
                        class="form-control"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="lembrar" name="lembrar">
                    <label class="form-check-label small" for="lembrar">
                        Manter conectado por 7 dias (cookie persistente)
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
                </button>
            </form>

            <hr class="my-4">

            <div class="text-center small">
                Ainda não possui conta?
                <a href="cadastro_usuario.php" class="text-decoration-none fw-semibold">Cadastre-se aqui</a>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-3 small mb-0" role="alert">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Acesso de demonstração:</strong> <code>admin@ifnmg.edu.br</code> / senha: <code>password</code>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
