<?php
include __DIR__ . '/../../config/auth.php';

if (is_post()) {
    $usuario = find_user_by_email(input('email', ''));
    if ($usuario) {
        send_password_reset_email($usuario);
        log_action('solicitar_reset', 'usuarios', $usuario['id'], null, $usuario['id']);
    }
    flash('success', 'Se o e-mail existir, o link de recuperação foi enviado.');
    redirect_to('login');
}
$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar senha</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Recuperar senha</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <form method="post" class="grid">
                <div>
                    <label>E-mail</label>
                    <input type="email" name="email" required>
                </div>
                <button type="submit">Enviar link</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
