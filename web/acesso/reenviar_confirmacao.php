<?php
include __DIR__ . '/../../config/auth.php';

if (current_user()) {
    redirect_to('acompanhamento');
}

if (is_post()) {
    resend_confirmation_request(input('email', ''));
    flash('success', 'Se o cadastro existir e ainda não estiver confirmado, o e-mail foi reenviado.');
    redirect_to('reenviar-confirmacao');
}

$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reenviar confirmação</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Reenviar confirmação</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <form method="post" class="grid">
                <div>
                    <label>E-mail</label>
                    <input type="email" name="email" required>
                </div>
                <button type="submit">Reenviar</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
