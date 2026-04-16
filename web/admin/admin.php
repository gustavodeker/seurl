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
$usuarios = admin_users();
$logs = admin_logs();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel">
            <h1>Admin</h1>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th>Nível</th>
                            <th>Plano</th>
                            <th>Status</th>
                            <th>Confirmação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?= e($usuario['nome']) ?><br><span class="muted"><?= e($usuario['email']) ?></span></td>
                                <td><?= e($usuario['nivel']) ?></td>
                                <td><?= e($usuario['plano']) ?></td>
                                <td><?= e($usuario['plano_status']) ?></td>
                                <td><?= !empty($usuario['email_confirmado_em']) ? 'Confirmado' : 'Pendente' ?></td>
                                <td>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="action" value="update_plan">
                                        <input type="hidden" name="usuario_id" value="<?= e($usuario['id']) ?>">
                                        <select name="plano">
                                            <option value="gratis" <?= $usuario['plano'] === 'gratis' ? 'selected' : '' ?>>Grátis</option>
                                            <option value="premium" <?= $usuario['plano'] === 'premium' ? 'selected' : '' ?>>Premium</option>
                                        </select>
                                        <select name="status_plano">
                                            <option value="ativo" <?= $usuario['plano_status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                            <option value="inativo" <?= $usuario['plano_status'] === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                                        </select>
                                        <button type="submit">Salvar</button>
                                    </form>
                                    <?php if (empty($usuario['email_confirmado_em'])): ?>
                                        <form method="post" class="inline-form" style="margin-top:8px;">
                                            <input type="hidden" name="action" value="resend_confirmation">
                                            <input type="hidden" name="usuario_id" value="<?= e($usuario['id']) ?>">
                                            <button type="submit" class="secondary">Reenviar confirmação</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>Logs</h2>
            <div class="table-wrap">
                <table>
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
                                <td><?= e($log['created_at']) ?></td>
                                <td><?= e($log['acao']) ?></td>
                                <td><?= e($log['entidade']) ?> / <?= e($log['entidade_id']) ?></td>
                                <td><?= e($log['email']) ?></td>
                                <td><?= e($log['detalhes']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
</body>
</html>
