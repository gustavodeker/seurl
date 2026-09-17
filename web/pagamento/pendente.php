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
            <h1>Pagamento pendente</h1>
            <p>Recebemos sua solicitação, mas o pagamento ainda está <strong>pendente</strong>.</p>
            <p>Se você pagou via Pix ou boleto, o plano Premium será ativado automaticamente assim que o pagamento for confirmado.</p>
            <p><a class="button" href="index.php?page=meu-plano">Acompanhar meu plano</a></p>
        </section>
    </div>
</main>
</body>
</html>