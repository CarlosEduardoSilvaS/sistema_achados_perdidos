<?php
require_once __DIR__ . '/includes/verifica_login.php';
require_once __DIR__ . '/config/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    definir_mensagem('danger', 'Objeto não encontrado.');
    header('Location: index.php');
    exit;
}

// Busca o objeto atual no banco
$sql_busca  = 'SELECT id, item, local_encontrado, data_encontro, status, retirado_por FROM objetos WHERE id = ? LIMIT 1';
$stmt_busca = mysqli_prepare($conexao, $sql_busca);
mysqli_stmt_bind_param($stmt_busca, 'i', $id);
mysqli_stmt_execute($stmt_busca);
$resultado  = mysqli_stmt_get_result($stmt_busca);
$objeto     = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt_busca);

if (!$objeto) {
    definir_mensagem('danger', 'Objeto não encontrado no banco de dados.');
    header('Location: index.php');
    exit;
}

$erro             = '';
$item             = $objeto['item'];
$local_encontrado = $objeto['local_encontrado'];
$data_encontro    = $objeto['data_encontro'];
$status           = $objeto['status'];
$retirado_por     = $objeto['retirado_por'] ?? '';

// Se veio pelo botão rápido "Devolver", já pré-seleciona o status "Devolvido"
$modo_devolucao = (($_GET['acao'] ?? '') === 'devolver');
if ($modo_devolucao && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $status = 'Devolvido';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item             = trim($_POST['item'] ?? '');
    $local_encontrado = trim($_POST['local_encontrado'] ?? '');
    $data_encontro    = trim($_POST['data_encontro'] ?? '');
    $status           = $_POST['status'] ?? 'Aguardando dono';
    $retirado_por     = trim($_POST['retirado_por'] ?? '');

    if ($status !== 'Aguardando dono' && $status !== 'Devolvido') {
        $status = 'Aguardando dono';
    }

    if ($item === '' || $local_encontrado === '' || $data_encontro === '') {
        $erro = 'Preencha todos os campos obrigatórios do objeto.';
    } elseif ($status === 'Devolvido' && $retirado_por === '') {
        $erro = 'Informe o nome de quem retirou o objeto para marcar como Devolvido.';
    } else {
        // Se voltou para "Aguardando dono", limpa o campo retirado_por
        $retirado_valor = ($status === 'Devolvido') ? $retirado_por : null;

        $sql_update = 'UPDATE objetos
                       SET item = ?, local_encontrado = ?, data_encontro = ?, status = ?, retirado_por = ?
                       WHERE id = ?';
        $stmt       = mysqli_prepare($conexao, $sql_update);
        mysqli_stmt_bind_param($stmt, 'sssssi', $item, $local_encontrado, $data_encontro, $status, $retirado_valor, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            $msg = ($status === 'Devolvido')
                ? 'Devolução registrada com sucesso!'
                : 'Objeto atualizado com sucesso!';
            definir_mensagem('success', $msg);
            header('Location: index.php');
            exit;
        } else {
            $erro = 'Erro ao atualizar o registro no banco de dados.';
            mysqli_stmt_close($stmt);
        }
    }
}

$titulo_pagina = $modo_devolucao ? 'Registrar Devolução' : 'Editar Objeto';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h1 class="h5 mb-0 fw-bold">
                    <?php if ($modo_devolucao): ?>
                        <i class="bi bi-check2-circle text-success me-2"></i>Registrar Devolução do Objeto
                    <?php else: ?>
                        <i class="bi bi-pencil-square text-primary me-2"></i>Editar Objeto #<?= (int) $id ?>
                    <?php endif; ?>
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

                <form method="POST" action="editar.php?id=<?= (int) $id ?>" novalidate>
                    <input type="hidden" name="id" value="<?= (int) $id ?>">

                    <div class="mb-3">
                        <label for="item" class="form-label fw-semibold">Objeto encontrado *</label>
                        <input
                            type="text"
                            class="form-control"
                            id="item"
                            name="item"
                            value="<?= e($item) ?>"
                            required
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
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="data_encontro" class="form-label fw-semibold">Data do encontro *</label>
                        <input
                            type="date"
                            class="form-control"
                            id="data_encontro"
                            name="data_encontro"
                            value="<?= e($data_encontro) ?>"
                            required
                        >
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Status do objeto *</label>
                        <select class="form-select" id="status" name="status" onchange="alternarCampoRetirado()">
                            <option value="Aguardando dono" <?= $status === 'Aguardando dono' ? 'selected' : '' ?>>
                                Aguardando dono
                            </option>
                            <option value="Devolvido" <?= $status === 'Devolvido' ? 'selected' : '' ?>>
                                Devolvido
                            </option>
                        </select>
                    </div>

                    <div class="mb-4" id="grupo-retirado-por">
                        <label for="retirado_por" class="form-label fw-semibold">Nome de quem retirou o objeto</label>
                        <input
                            type="text"
                            class="form-control"
                            id="retirado_por"
                            name="retirado_por"
                            value="<?= e($retirado_por) ?>"
                            placeholder="Informe o nome completo de quem retirou"
                            <?= $modo_devolucao ? 'autofocus' : '' ?>
                        >
                        <div class="form-text">Obrigatório quando o status for alterado para <strong>Devolvido</strong>.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function alternarCampoRetirado() {
    const status = document.getElementById('status').value;
    const campo  = document.getElementById('retirado_por');
    const grupo  = document.getElementById('grupo-retirado-por');

    if (status === 'Devolvido') {
        grupo.style.display = 'block';
        campo.required = true;
    } else {
        grupo.style.display = 'none';
        campo.required = false;
    }
}
alternarCampoRetirado();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
