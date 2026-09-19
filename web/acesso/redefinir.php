<?php
include __DIR__ . '/../../config/auth.php';

$token = query('token', '');
$registro = $token ? active_token($token, 'recuperacao') : null;

if (!$registro) {
    flash('error', 'Token inválido ou expirado.');
    redirect_to('login');
}

if (is_post()) {
    $senha = input('senha', '');
    $confirmar = input('confirmar_senha', '');

    if ($senha !== $confirmar) {
        flash('error', 'As senhas não conferem.');
    } elseif (!password_is_strong($senha)) {
        flash('error', 'Senha deve ter ao menos 8 caracteres com letras e números.');
    } else {
        execute_sql('UPDATE usuarios SET senha_hash = ?, updated_at = ?, sessao_token = NULL WHERE id = ?', [password_hash($senha, PASSWORD_DEFAULT), current_datetime(), $registro['usuario_id']]);
        execute_sql('UPDATE tokens_email SET usado_em = ? WHERE id = ?', [current_datetime(), $registro['id']]);
        execute_sql('UPDATE sessoes_ativas SET encerrada_em = ? WHERE usuario_id = ? AND encerrada_em IS NULL', [current_datetime(), $registro['usuario_id']]);
        log_action('reset_senha', 'usuarios', $registro['usuario_id'], null, $registro['usuario_id']);
        flash('success', 'Senha redefinida.');
        redirect_to('login');
    }
}
$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Redefinir senha</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Redefinir senha</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <form method="post" class="grid">
                <?= csrf_field() ?>
                <div>
                    <label>Nova senha</label>
                    <input type="password" name="senha" minlength="8" required>
                </div>
                <div>
                    <label>Confirmar senha</label>
                    <input type="password" name="confirmar_senha" minlength="8" required>
                </div>
                <button type="submit">Salvar nova senha</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
