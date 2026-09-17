<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
if (!$usuario) {
    redirect_to('login');
}

$collectionStatus = query('collection_status', '');
$paymentId = query('payment_id', '');
$externalReference = query('external_reference', '');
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
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Pagamento</h1>

            <?php if ($collectionStatus === 'approved' || $collectionStatus === 'success'): ?>
                <p>Muito obrigado! Seu pagamento foi <strong>aprovado</strong> e sua conta foi atualizada para Premium.</p>
                <p><a class="button" href="index.php?page=meu-plano">Ver meu plano</a></p>
            <?php elseif ($collectionStatus === 'pending' || $collectionStatus === 'in_process'): ?>
                <p>Seu pagamento está <strong>pendente</strong>. Assim que for confirmado, seu plano Premium será ativado automaticamente.</p>
                <p>Se pagou via Pix ou boleto, isso pode levar alguns minutos.</p>
                <p><a class="button" href="index.php?page=meu-plano">Ver meu plano</a></p>
            <?php else: ?>
                <p>Não foi possível confirmar o pagamento. Se você já pagou, aguarde alguns instantes.</p>
                <p><a class="button" href="index.php?page=meu-plano">Ver meu plano</a></p>
                <p><a href="index.php?page=assinar-premium">Tentar novamente</a></p>
            <?php endif; ?>

            <?php if ($paymentId !== ''): ?>
                <p><small>Referência do pagamento: <?= e($paymentId) ?></small></p>
            <?php endif; ?>
        </section>
    </div>
</main>
</body>
</html>