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

    $mpEmail = mb_strtolower(trim((string) query('mp_email', '')));

    if (!filter_var($mpEmail, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Informe o e-mail da sua conta Mercado Pago.');
        redirect_to('assinar-premium');
    }

    $ultimaAssinatura = fetch_one('SELECT * FROM assinaturas WHERE usuario_id = ? ORDER BY id DESC LIMIT 1', [$usuario['id']]);

    if ($ultimaAssinatura && in_array($ultimaAssinatura['status'], ['pending', 'autorizado'], true)) {
        $emailExistente = (string) ($ultimaAssinatura['payer_email'] ?? '');
        $initPoint = '';
        $res = mp_api_request('GET', '/preapproval/' . urlencode($ultimaAssinatura['mp_preapproval_id']));
        if ($res['success']) {
            if ($emailExistente === '') {
                $emailExistente = (string) ($res['data']['payer']['email'] ?? ($res['data']['payer_email'] ?? ''));
            }
            $initPoint = (string) ($res['data']['init_point'] ?? '');
            if ($emailExistente !== '' && $initPoint !== '' && strcasecmp($emailExistente, $mpEmail) === 0) {
                redirect_absolute($initPoint);
            }
        }
        if (strcasecmp($emailExistente, $mpEmail) !== 0 && $ultimaAssinatura['status'] === 'pending') {
            mp_api_request('PUT', '/preapproval/' . urlencode($ultimaAssinatura['mp_preapproval_id']), ['status' => 'cancelled']);
            execute_sql('UPDATE assinaturas SET status = "cancelled", atualizado_em = ? WHERE id = ?', [current_datetime(), $ultimaAssinatura['id']]);
        }
    }

    $assinatura = criar_assinatura_mp($usuario, $mpEmail);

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
            <form method="post" style="display:grid;gap:12px;text-align:left;">
                <div style="display:grid;gap:6px;">
                    <label for="mp_email" style="font-weight:700;">E-mail da sua conta Mercado Pago</label>
                    <input type="email" id="mp_email" name="mp_email" required
                           placeholder="seuemail@exemplo.com"
                           value="<?= e($usuario['email']) ?>">
                    <small style="color:var(--grau);">O pagamento no Mercado Pago deve ser feito com o <strong>mesmo e-mail</strong> da conta que você usará para pagar. Se a sua conta Mercado Pago usa outro e-mail, informe ele aqui.</small>
                </div>
                <button type="submit">Efetuar assinatura no Mercado Pago</button>
            </form>
            <p><a href="index.php?page=planos">Voltar para planos</a></p>
        </section>
    </div>
</main>
</body>
</html>