<?php
include __DIR__ . '/../../config/auth.php';
ensure_pagamentos_schema();
ensure_assinaturas_schema();

$usuario = current_user();
if (!$usuario) {
    flash('error', 'Faça login para assinar o plano premium.');
    redirect_to('login');
}

if (is_post()) {
    $planoAtual = current_plan($usuario);
    if ($planoAtual === 'premium') {
        flash('success', 'Você já possui o plano premium ativo.');
        redirect_to('meu-plano');
    }

    $ultimaAssinatura = fetch_one('SELECT * FROM assinaturas WHERE usuario_id = ? ORDER BY id DESC LIMIT 1', [$usuario['id']]);

    if ($ultimaAssinatura && in_array($ultimaAssinatura['status'], ['pending', 'autorizado'], true)) {
        if ($ultimaAssinatura['status'] === 'pending' && empty($ultimaAssinatura['payer_email'])) {
            $res = mp_api_request('GET', '/preapproval/' . urlencode($ultimaAssinatura['mp_preapproval_id']));
            if ($res['success'] && !empty($res['data']['init_point'])) {
                redirect_absolute($res['data']['init_point']);
            }
        } elseif ($ultimaAssinatura['status'] === 'pending' && !empty($ultimaAssinatura['payer_email'])) {
            mp_api_request('PUT', '/preapproval/' . urlencode($ultimaAssinatura['mp_preapproval_id']), ['status' => 'cancelled']);
            execute_sql('UPDATE assinaturas SET status = "cancelled", atualizado_em = ? WHERE id = ?', [current_datetime(), $ultimaAssinatura['id']]);
        }
    }

    $assinatura = criar_assinatura_mp($usuario);

    if (!$assinatura || empty($assinatura['init_point'])) {
        flash('error', 'Não foi possível iniciar a assinatura. Tente novamente.');
        redirect_to('planos');
    }

    redirect_absolute($assinatura['init_point']);
}

$premiumPrice = plan_price_display('premium');
$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assinar Premium - Seurl</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto; text-align: center;">
            <h1>Assinar Premium</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <p>Você está contratando o plano <strong>Premium</strong> por <strong><?= e($premiumPrice) ?>/mês</strong>.</p>
            <p style="color:var(--grau);">Você será direcionado para o checkout do Mercado Pago e poderá pagar com a conta que preferir.</p>
            <form method="post" style="display:grid;gap:12px;text-align:left;">
                <?= csrf_field() ?>
                <button type="submit">Efetuar assinatura no Mercado Pago</button>
            </form>
            <p><a href="index.php?page=planos">Voltar para planos</a></p>
        </section>
    </div>
</main>
</body>
</html>