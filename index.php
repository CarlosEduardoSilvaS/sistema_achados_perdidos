<?php
require_once __DIR__ . '/includes/verifica_login.php';
require_once __DIR__ . '/config/conexao.php';

// Filtro de busca opcional (por item, local encontrado ou quem retirou)
$busca = trim($_GET['busca'] ?? '');

if ($busca !== '') {
    $termo = '%' . $busca . '%';
    $sql   = 'SELECT id, item, local_encontrado, data_encontro, status, retirado_por
              FROM objetos
              WHERE item LIKE ? OR local_encontrado LIKE ? OR retirado_por LIKE ?
              ORDER BY data_encontro DESC, id DESC';
    $stmt  = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 'sss', $termo, $termo, $termo);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $sql       = 'SELECT id, item, local_encontrado, data_encontro, status, retirado_por
                  FROM objetos
                  ORDER BY data_encontro DESC, id DESC';
    $resultado = mysqli_query($conexao, $sql);
}

// Separa os itens entre "Aguardando dono" e "Devolvidos"
$aguardando = [];
$devolvidos = [];

if ($resultado) {
    while ($linha = mysqli_fetch_assoc($resultado)) {
        if ($linha['status'] === 'Devolvido') {
            $devolvidos[] = $linha;
        } else {
            $aguardando[] = $linha;
        }
    }
}

if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}

$total_aguardando = count($aguardando);
$total_devolvidos = count($devolvidos);
$total_geral      = $total_aguardando + $total_devolvidos;

$titulo_pagina = 'Painel de Objetos';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Alert informativo no topo (componente Bootstrap exigido) -->
<div class="alert alert-info d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 shadow-sm" role="alert">
    <div>
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Controle de Achados e Perdidos:</strong>
        Atualmente existem <strong><?= $total_aguardando ?></strong> objeto(s) aguardando dono e
        <strong><?= $total_devolvidos ?></strong> já devolvido(s).
    </div>
    <a href="cadastrar.php" class="btn btn-primary btn-sm text-nowrap">
        <i class="bi bi-plus-lg me-1"></i>Registrar Novo Objeto
    </a>
</div>

<!-- Cards de resumo -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Registrado</div>
                <div class="fs-3 fw-bold text-primary"><?= $total_geral ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat stat-danger shadow-sm">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Aguardando Dono</div>
                <div class="fs-3 fw-bold text-danger"><?= $total_aguardando ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat stat-success shadow-sm">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Devolvidos</div>
                <div class="fs-3 fw-bold text-success"><?= $total_devolvidos ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Barra de busca -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        name="busca"
                        value="<?= e($busca) ?>"
                        placeholder="Pesquisar por objeto, local encontrado ou nome de quem retirou..."
                    >
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Buscar</button>
                <?php if ($busca !== ''): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Limpar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- ===================================================================== -->
<!-- SEÇÃO 1: OBJETOS AGUARDANDO DONO                                      -->
<!-- ===================================================================== -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h2 class="h5 mb-0 fw-bold">
            <i class="bi bi-hourglass-split text-danger me-2"></i>
            Objetos Aguardando Dono
        </h2>
        <span class="badge bg-danger rounded-pill"><?= $total_aguardando ?></span>
    </div>

    <div class="card-body p-0">
        <?php if ($total_aguardando === 0): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                Nenhum objeto aguardando dono no momento.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Objeto</th>
                            <th>Local Encontrado</th>
                            <th>Data do Encontro</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aguardando as $obj): ?>
                            <tr>
                                <td class="text-muted"><?= (int) $obj['id'] ?></td>
                                <td class="fw-semibold"><?= e($obj['item']) ?></td>
                                <td>
                                    <i class="bi bi-geo-alt text-muted me-1"></i>
                                    <?= e($obj['local_encontrado']) ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($obj['data_encontro'])) ?></td>
                                <td>
                                    <span class="badge bg-danger">Aguardando dono</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= (int) $obj['id'] ?>&acao=devolver" class="btn btn-success btn-sm" title="Registrar devolução">
                                        <i class="bi bi-check2-circle me-1"></i>Devolver
                                    </a>
                                    <a href="editar.php?id=<?= (int) $obj['id'] ?>" class="btn btn-outline-primary btn-sm" title="Editar objeto">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="excluir.php" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este registro?');">
                                        <input type="hidden" name="id" value="<?= (int) $obj['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir objeto">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ===================================================================== -->
<!-- SEÇÃO 2: OBJETOS DEVOLVIDOS                                           -->
<!-- ===================================================================== -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h2 class="h5 mb-0 fw-bold">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Objetos Devolvidos
        </h2>
        <span class="badge bg-success rounded-pill"><?= $total_devolvidos ?></span>
    </div>

    <div class="card-body p-0">
        <?php if ($total_devolvidos === 0): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-archive fs-3 d-block mb-2"></i>
                Nenhum objeto devolvido registrado ainda.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Objeto</th>
                            <th>Local Encontrado</th>
                            <th>Data do Encontro</th>
                            <th>Retirado Por</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($devolvidos as $obj): ?>
                            <tr>
                                <td class="text-muted"><?= (int) $obj['id'] ?></td>
                                <td class="fw-semibold"><?= e($obj['item']) ?></td>
                                <td>
                                    <i class="bi bi-geo-alt text-muted me-1"></i>
                                    <?= e($obj['local_encontrado']) ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($obj['data_encontro'])) ?></td>
                                <td>
                                    <i class="bi bi-person-check text-success me-1"></i>
                                    <?= e($obj['retirado_por'] ?: '-') ?>
                                </td>
                                <td>
                                    <span class="badge bg-success">Devolvido</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= (int) $obj['id'] ?>" class="btn btn-outline-primary btn-sm" title="Editar registro">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="excluir.php" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este registro antigo?');">
                                        <input type="hidden" name="id" value="<?= (int) $obj['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir registro">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
