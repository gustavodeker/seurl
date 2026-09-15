<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
$planoAtual = current_plan($usuario);
$premiumPrice = plan_price_display('premium');
$freeTrackingLabel = plan_public_tracking_label('gratis');
$premiumTrackingLabel = plan_public_tracking_label('premium');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Planos - Seurl</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main home-main">
    <div class="container grid">
        <section class="grid grid-2 plans-comparison">
            <div class="card plan-card">
                <h3>Conta grátis</h3>
                <p class="plan-price">R$ 0,00</p>
                <?php if (!$usuario): ?>
                    <a class="button plan-cta" href="index.php?page=cadastro">Criar conta</a>
                <?php elseif ($planoAtual === 'gratis'): ?>
                    <button type="button" class="button secondary plan-cta" disabled style="border-color:#9ca3af;color:#6b7280;background:#f3f4f6;cursor:not-allowed;">Plano atual</button>
                <?php endif; ?>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li><?= e($freeTrackingLabel) ?></li>
                    <li>Definir data de expiração</li>
                    <li>Definir senha de acesso</li>
                    <li>Gerar QRCODE</li>
                </ul>
            </div>

            <div class="card plan-card">
                <h3>Conta premium</h3>
                <p class="plan-price"><?= e($premiumPrice) ?></p>
                <?php if (!$usuario): ?>
                    <a class="button plan-cta" href="index.php?page=cadastro">Criar conta e assinar</a>
                <?php elseif ($planoAtual === 'premium'): ?>
                    <button type="button" class="button secondary plan-cta" disabled style="border-color:#9ca3af;color:#6b7280;background:#f3f4f6;cursor:not-allowed;">Plano atual</button>
                <?php else: ?>
                    <a class="button plan-cta" href="index.php?page=assinar-premium">Assinar agora</a>
                <?php endif; ?>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li><?= e($premiumTrackingLabel) ?></li>
                    <li>Definir data de expiração</li>
                    <li>Definir senha de acesso</li>
                    <li>Gerar QRCODE</li>
                    <li>Definir categorias para organização</li>
                    <li>Links personalizados</li>
                    <li>Edição de URL destino mantendo o URL encurtado</li>
                </ul>
            </div>
        </section>
    </div>
</main>
</body>
</html>
