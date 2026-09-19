<?php
include __DIR__ . '/../../config/auth.php';
ensure_pagamentos_schema();
ensure_assinaturas_schema();

$usuario = current_user();
if (!$usuario) {
    redirect_to('login');
}

$planoAtual = current_plan($usuario);
$pagamentos = listar_pagamentos($usuario['id']);
$assinatura = fetch_one('SELECT * FROM assinaturas WHERE usuario_id = ? ORDER BY id DESC LIMIT 1', [$usuario['id']]);

$assinaturaMp = null;
if ($assinatura && in_array($assinatura['status'], ['pending', 'autorizado', 'ativo', 'active'], true)) {
    $res = mp_api_request('GET', '/preapproval/' . urlencode($assinatura['mp_preapproval_id']));
    if ($res['success']) {
        $assinaturaMp = $res['data'];
    }
}

$proximaCobranca = null;
if ($assinaturaMp && !empty($assinaturaMp['next_payment_date'])) {
    $proximaCobranca = date('d/m/Y', strtotime($assinaturaMp['next_payment_date']));
}

$planoInicio = $usuario['plano_inicio'] ? date('d/m/Y', strtotime($usuario['plano_inicio'])) : null;
$premiumPrice = plan_price_display('premium');

$statusLabel = [
    'pending' => 'Pendente',
    'approved' => 'Aprovado',
    'rejected' => 'Recusado',
    'cancelled' => 'Cancelado',
    'refunded' => 'Reembolsado',
    'in_process' => 'Em processamento',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meu Plano - Seurl</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 720px; margin: 0 auto;">
            <h1>Meu Plano</h1>

            <div style="border:1px solid var(--line); border-radius:10px; padding:16px; margin-bottom:24px;">
                <p><strong>Plano atual:</strong> <?= $planoAtual === 'premium' ? 'Premium' : 'Grátis' ?></p>
                <?php if ($planoAtual === 'premium'): ?>
                    <p><strong>Valor:</strong> <?= e($premiumPrice) ?>/mês</p>
                    <?php if ($planoInicio): ?><p><strong>Ativo desde:</strong> <?= e($planoInicio) ?></p><?php endif; ?>
                    <?php if ($proximaCobranca): ?><p><strong>Próxima cobrança:</strong> <?= e($proximaCobranca) ?></p><?php endif; ?>
                    <form method="post" action="index.php?page=cancelar-assinatura" onsubmit="return confirm('Deseja realmente cancelar sua assinatura? Você voltará ao plano grátis.');">
                        <?= csrf_field() ?>
                        <button type="submit" class="button secondary">Cancelar assinatura</button>
                    </form>
                <?php else: ?>
                    <p>Você está no plano gratuito. Acesse recursos premium assinando agora.</p>
                    <p><a class="button" href="index.php?page=assinar-premium">Assinar Premium</a></p>
                <?php endif; ?>
            </div>

            <?php if ($pagamentos): ?>
                <h2>Histórico de pagamentos</h2>
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="text-align:left; border-bottom:2px solid var(--line);">
                            <th style="padding:8px;">Data</th>
                            <th style="padding:8px;">Valor</th>
                            <th style="padding:8px;">Status</th>
                            <th style="padding:8px;">Pagamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentos as $pag): ?>
                            <tr style="border-bottom:1px solid var(--line);">
                                <td style="padding:8px;"><?= e(date('d/m/Y H:i', strtotime($pag['criado_em']))) ?></td>
                                <td style="padding:8px;">R$ <?= e(number_format($pag['valor_centavos'] / 100, 2, ',', '.')) ?></td>
                                <td style="padding:8px;"><?= e($statusLabel[$pag['status']] ?? $pag['status']) ?></td>
                                <td style="padding:8px;"><?= e($pag['meio_pagamento'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Você ainda não possui pagamentos registrados.</p>
            <?php endif; ?>
        </section>
    </div>
</main>
</body>
</html>