<?php
include __DIR__ . '/../../config/auth.php';

$contatoTitle = 'Contato – Seurl';
$contatoDescription = 'Fale com a equipe do Seurl. Suporte, dúvidas sobre planos, sugestões e imprensa.';
$contatoCanonical = app_url('index.php?page=contato');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($contatoTitle) ?></title>
    <meta name="description" content="<?= e($contatoDescription) ?>">
    <link rel="canonical" href="<?= e($contatoCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($contatoTitle) ?>">
    <meta property="og:description" content="<?= e($contatoDescription) ?>">
    <meta property="og:url" content="<?= e($contatoCanonical) ?>">
    <meta property="og:image" content="<?= e(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel">
            <h1>Contato</h1>
            <p>Ficou com dúvidas, quer sugerir uma melhoria ou precisa de suporte? Envie uma mensagem para o nosso e-mail:</p>
            <p><strong>contato@seurl.com.br</strong></p>
            <p>Respondemos o quanto antes, em horário comercial (Brasília).</p>
            <h2>Dúvidas técnicas?</h2>
            <p>Confira os artigos do <a href="/blog">blog</a> sobre links curtos, métricas e marketing digital.</p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>