<?php
include __DIR__ . '/../../config/auth.php';

$slug = query('c', '');
$link = $slug ? find_redirect_link($slug) : null;

if (!$link) {
    http_response_code(404);
    exit('URL não encontrada.');
}

if (!empty($link['expira_em']) && strtotime($link['expira_em']) < time()) {
    http_response_code(410);
    exit('Link expirado.');
}

if (!empty($link['senha_hash']) && !has_password_link_access($slug)) {
    if (is_post()) {
        $senha = input('senha', '');
        if (password_verify($senha, $link['senha_hash'])) {
            authorize_password_link($slug);
            register_click($link);
            redirect_absolute($link['urldestino']);
        }
        $erro = 'Senha inválida.';
    }
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Link protegido</title>
    </head>
    <body>
    <?php include __DIR__ . '/../header.php'; ?>
    <main class="main">
        <div class="container">
            <section class="panel" style="max-width: 520px; margin: 0 auto;">
                <h1>Link protegido</h1>
                <?php if (!empty($erro)): ?><div class="flash error"><?= e($erro) ?></div><?php endif; ?>
                <form method="post" class="grid">
                    <div>
                        <label>Senha</label>
                        <input type="password" name="senha" required>
                    </div>
                    <button type="submit">Acessar</button>
                </form>
            </section>
        </div>
    </main>
    </body>
    </html>
    <?php
    exit;
}

register_click($link);
redirect_absolute($link['urldestino']);
