<?php
include __DIR__ . '/../../config/auth.php';

if (current_user()) {
    redirect_to('acompanhamento');
}

if (is_post()) {
    $error = register_user(input('nome', ''), input('email', ''), input('senha', ''));
    if ($error) {
        flash('error', $error);
    } else {
        flash('success', 'Cadastro realizado. Confirme o e-mail para liberar o login.');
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
    <title>Cadastro</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Cadastro</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <form method="post" class="grid">
                <?= csrf_field() ?>
                <div>
                    <label>Nome</label>
                    <input type="text" name="nome" required>
                </div>
                <div>
                    <label>E-mail</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Senha</label>
                    <input type="password" name="senha" minlength="8" required>
                </div>
                <button type="submit">Criar conta</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>
