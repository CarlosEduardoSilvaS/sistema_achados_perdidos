<?php
require_once __DIR__ . '/includes/verifica_login.php';
require_once __DIR__ . '/config/conexao.php';

$erro             = '';
$item             = '';
$local_encontrado = '';
$data_encontro    = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item             = trim($_POST['item'] ?? '');
    $local_encontrado = trim($_POST['local_encontrado'] ?? '');
    $data_encontro    = trim($_POST['data_encontro'] ?? '');

    if ($item === '' || $local_encontrado === '' || $data_encontro === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        $status = 'Aguardando dono';
        $sql    = 'INSERT INTO objetos (item, local_encontrado, data_encontro, status, retirado_por)
                   VALUES (?, ?, ?, ?, NULL)';
        $stmt   = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, 'ssss', $item, $local_encontrado, $data_encontro, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            definir_mensagem('success', 'Objeto registrado com sucesso!');
            header('Location: index.php');
            exit;
        } else {
            $erro = 'Erro ao salvar o objeto no banco de dados.';
            mysqli_stmt_close($stmt);
        }
    }
}

$titulo_pagina = 'Registrar Objeto Encontrado';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h1 class="h5 mb-0 fw-bold">
                    <i class="bi bi-plus-circle-fill text-primary me-2"></i>
                    Registrar Objeto Encontrado
                </h1>
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Voltar
                </a>
            </div>

            <div class="card-body p-4">
                <?php if ($erro !== ''): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <?= e($erro) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="cadastrar.php" novalidate>
                    <div class="mb-3">
                        <label for="item" class="form-label fw-semibold">Objeto encontrado *</label>
                        <input
                            type="text"
                            class="form-control"
                            id="item"
                            name="item"
                            value="<?= e($item) ?>"
                            placeholder="Ex.: Guarda-chuva preto, Carteira de couro, Chave de carro..."
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="local_encontrado" class="form-label fw-semibold">Local onde foi encontrado *</label>
                        <input
                            type="text"
                            class="form-control"
                            id="local_encontrado"
                            name="local_encontrado"
                            value="<?= e($local_encontrado) ?>"
                            placeholder="Ex.: Biblioteca, Sala A-05, Quadra de Esportes..."
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="data_encontro" class="form-label fw-semibold">Data em que foi encontrado *</label>
                        <input
                            type="date"
                            class="form-control"
                            id="data_encontro"
                            name="data_encontro"
                            value="<?= e($data_encontro) ?>"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-save me-1"></i>Salvar Registro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
