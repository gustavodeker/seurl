<?php
include __DIR__ . '/../../config/auth.php';
require_admin();
$admin = current_user();

if (is_post()) {
    $action = input('action', 'update_plan');

    if ($action === 'resend_confirmation') {
        $targetUser = find_user_by_id(input('usuario_id', ''));
        $error = resend_confirmation_for_user($targetUser, $admin['id']);
        flash($error ? 'error' : 'success', $error ?: 'Confirmação reenviada.');
        redirect_to('admin');
    }

    $error = admin_update_plan($admin, input('usuario_id', ''), input('plano', ''), input('status_plano', ''));
    flash($error ? 'error' : 'success', $error ?: 'Plano atualizado.');
    redirect_to('admin');
}

$messages = consume_flash();
$filters = [
    'plano' => query('plano', ''),
    'status' => query('status', ''),
    'search' => trim(query('search', '')),
];

$perPageChoices = [10, 20, 50];
$perPage = (int) query('membros_qtd', '10');
if (!in_array($perPage, $perPageChoices, true)) {
    $perPage = 10;
}
$currentPage = max(1, (int) query('membros_page', '1'));
$total = count_admin_users($filters);
$totalPages = max(1, (int) ceil($total / $perPage));
if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;
$usuarios = admin_users_filtered($filters, $perPage, $offset);

$queryBase = [
    'page' => 'admin',
    'plano' => $filters['plano'],
    'status' => $filters['status'],
    'search' => $filters['search'],
    'membros_qtd' => $perPage,
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Membros</title>
</head>
<body><?php include __DIR__ . '/../header.php'; ?>
<main class="main admin-main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel links-submenu-panel">
            <nav class="links-submenu" aria-label="Submenu de administração">
                <a class="submenu-link active" href="index.php?page=admin">Usuários</a>
                <a class="submenu-link" href="index.php?page=admin-planos-funcoes">Funções de planos</a>
                <a class="submenu-link" href="index.php?page=admin-logs">Logs</a>
            </nav>
        </section>

        <section class="panel links-panel">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <h1 class="text-lg font-bold">Membros (<?= (int) $total ?>)</h1>
            </div>

            <form method="get" class="links-filter-row" style="margin-bottom: 10px;">
                <input type="hidden" name="page" value="admin">
                <input type="hidden" name="membros_page" value="1">

                <select name="plano" class="compact-control" aria-label="Filtro de plano">
                    <option value="">Plano: todos</option>
                    <option value="gratis" <?= $filters['plano'] === 'gratis' ? 'selected' : '' ?>>Grátis</option>
                    <option value="premium" <?= $filters['plano'] === 'premium' ? 'selected' : '' ?>>Premium</option>
                </select>

                <select name="status" class="compact-control" aria-label="Filtro de status">
                    <option value="">Status: todos</option>
                    <option value="ativo" <?= $filters['status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                    <option value="inativo" <?= $filters['status'] === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                </select>

                <input
                    type="text"
                    name="search"
                    class="compact-control"
                    aria-label="Pesquisa de membros"
                    placeholder="Pesquisar por nome ou e-mail"
                    value="<?= e($filters['search']) ?>"
                >

                <button type="submit" class="compact-control">Pesquisar</button>
                <a class="button secondary compact-control" href="index.php?page=admin&membros_page=1">Limpar</a>

                <label class="membros-per-page" style="display:inline-flex;align-items:center;gap:6px;margin:0;">
                    <span class="muted">Por página:</span>
                    <select name="membros_qtd" class="compact-control" aria-label="Quantidade por página" onchange="this.form.submit()">
                        <?php foreach ($perPageChoices as $choice): ?>
                            <option value="<?= (int) $choice ?>" <?= $perPage === $choice ? 'selected' : '' ?>><?= (int) $choice ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </form>

            <div class="table-wrap">
                <table class="admin-users-table table-dense">
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th>Cadastro</th>
                            <th>Plano</th>
                            <th>Status</th>
                            <th>Confirmação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td title="<?= e($usuario['nome']) ?> (<?= e($usuario['email']) ?>)">
                                    <span class="admin-user-name"><?= e($usuario['nome']) ?></span>
                                    <span class="muted admin-user-email"><?= e($usuario['email']) ?></span>
                                </td>
                                <td><?= !empty($usuario['created_at']) ? e(date('d/m/Y', strtotime($usuario['created_at']))) : '-' ?></td>
                                <td><?= e(ucfirst($usuario['plano'])) ?></td>
                                <td><?= e(ucfirst($usuario['plano_status'])) ?></td>
                                <td><?= !empty($usuario['email_confirmado_em']) ? 'Confirmado' : 'Pendente' ?></td>
                                <td class="actions-cell">
                                    <div class="row-actions admin-row-actions">
                                        <form method="post" class="inline-form admin-user-actions">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="update_plan">
                                            <input type="hidden" name="usuario_id" value="<?= e($usuario['id']) ?>">
                                            <select name="plano" aria-label="Plano">
                                                <option value="gratis" <?= $usuario['plano'] === 'gratis' ? 'selected' : '' ?>>Grátis</option>
                                                <option value="premium" <?= $usuario['plano'] === 'premium' ? 'selected' : '' ?>>Premium</option>
                                            </select>
                                            <select name="status_plano" aria-label="Status do plano">
                                                <option value="ativo" <?= $usuario['plano_status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                                <option value="inativo" <?= $usuario['plano_status'] === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                                            </select>
                                            <button type="submit">Salvar</button>
                                        </form>
                                        <?php if (empty($usuario['email_confirmado_em'])): ?>
                                            <form method="post" class="admin-user-resend">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="resend_confirmation">
                                                <input type="hidden" name="usuario_id" value="<?= e($usuario['id']) ?>">
                                                <button type="submit" class="secondary" title="Reenviar confirmação">Reenviar</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="actions" style="margin-top: 12px; align-items: center;">
                <?php if ($currentPage > 1): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($queryBase, ['membros_page' => $currentPage - 1]))) ?>">Anterior</a>
                <?php endif; ?>
                <span class="muted">Página <?= (int) $currentPage ?> de <?= (int) $totalPages ?> (<?= (int) $total ?> membros)</span>
                <?php if ($currentPage < $totalPages): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($queryBase, ['membros_page' => $currentPage + 1]))) ?>">Próxima</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
</body>
</html>