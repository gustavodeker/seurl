<?php
include __DIR__ . '/../../config/auth.php';
require_admin();

$messages = consume_flash();
$filters = [
    'acao' => query('acao', ''),
    'search' => trim(query('search', '')),
];

$perPage = 20;
$currentPage = max(1, (int) query('logs_page', '1'));
$total = count_admin_logs($filters);
$totalPages = max(1, (int) ceil($total / $perPage));
if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;
$logs = admin_logs($filters, $perPage, $offset);
$actions = admin_log_actions();

$queryBase = [
    'page' => 'admin-logs',
    'acao' => $filters['acao'],
    'search' => $filters['search'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logs - Admin</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main admin-logs-main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel links-submenu-panel">
            <nav class="links-submenu" aria-label="Submenu de administração">
                <a class="submenu-link" href="index.php?page=admin">Usuários</a>
                <a class="submenu-link" href="index.php?page=admin-planos-funcoes">Funções de planos</a>
                <a class="submenu-link active" href="index.php?page=admin-logs">Logs</a>
            </nav>
        </section>

        <section class="panel links-panel">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h1 class="text-lg font-bold">Logs (<?= (int) $total ?>)</h1>
                <a class="button secondary btn-xs" href="index.php?page=admin">Voltar</a>
            </div>

            <form method="get" class="links-filter-row" style="margin-bottom: 10px;">
                <input type="hidden" name="page" value="admin-logs">
                <input type="hidden" name="logs_page" value="1">

                <select name="acao" class="compact-control" aria-label="Tipo de log">
                    <option value="">Tipo: todos</option>
                    <?php foreach ($actions as $action): ?>
                        <option value="<?= e($action['acao']) ?>" <?= $filters['acao'] === $action['acao'] ? 'selected' : '' ?>><?= e($action['acao']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input
                    type="text"
                    name="search"
                    class="compact-control"
                    aria-label="Pesquisa de logs"
                    placeholder="Pesquisar logs"
                    value="<?= e($filters['search']) ?>"
                >

                <button type="submit" class="compact-control">Pesquisar</button>
                <button type="submit" class="compact-control">Filtrar</button>
                <a class="button secondary compact-control" href="index.php?page=admin-logs&logs_page=1">Limpar</a>
            </form>

            <div class="table-wrap">
                <table class="admin-logs-table table-dense">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Ação</th>
                            <th>Entidade</th>
                            <th>Usuário</th>
                            <th>Detalhes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td title="<?= e($log['created_at']) ?>"><?= e($log['created_at']) ?></td>
                                <td title="<?= e($log['acao']) ?>"><?= e($log['acao']) ?></td>
                                <td title="<?= e($log['entidade']) ?> / <?= e($log['entidade_id']) ?>"><?= e($log['entidade']) ?> / <?= e($log['entidade_id']) ?></td>
                                <td title="<?= e($log['email']) ?>"><?= e($log['email']) ?></td>
                                <td class="admin-log-details" title="<?= e($log['detalhes']) ?>"><?= e($log['detalhes']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="actions" style="margin-top: 12px; align-items: center;">
                <?php if ($currentPage > 1): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($queryBase, ['logs_page' => $currentPage - 1]))) ?>">Anterior</a>
                <?php endif; ?>
                <span class="muted">Página <?= (int) $currentPage ?> de <?= (int) $totalPages ?> (<?= (int) $total ?> logs)</span>
                <?php if ($currentPage < $totalPages): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($queryBase, ['logs_page' => $currentPage + 1]))) ?>">Próxima</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
</body>
</html>
