<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
if (!$usuario) {
    redirect_to('login');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagamento - Seurl</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto; text-align: center;">
            <h1>Pagamento não concluído</h1>
            <p>O pagamento não pôde ser concluído. Você pode tentar novamente quando quiser.</p>
            <p><a class="button" href="index.php?page=assinar-premium">Tentar novamente</a></p>
            <p><a href="index.php?page=planos">Voltar para planos</a></p>
        </section>
    </div>
</main>
</body>
</html>