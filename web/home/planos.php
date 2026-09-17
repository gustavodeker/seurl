<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
$planoAtual = current_plan($usuario);
$premiumPrice = plan_price_display('premium');
$freeTrackingLabel = plan_public_tracking_label('gratis');
$premiumTrackingLabel = plan_public_tracking_label('premium');

$planosTitle = 'Planos e preços – Seurl Encurtador de URL';
$planosDescription = 'Planos do Seurl: conta grátis com encurtamento ilimitado e rastreamento básico, ou premium com categorias, links personalizados e métricas avançadas.';
$planosCanonical = app_url('index.php?page=planos');

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $planosTitle,
    'description' => $planosDescription,
    'url' => $planosCanonical,
    'mainEntity' => [
        '@type' => 'Product',
        'name' => 'Seurl Premium',
        'description' => 'Plano premium do encurtador Seurl com links personalizados, categorias e métricas avançadas.',
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'BRL',
            'price' => '19.90',
            'availability' => 'https://schema.org/InStock',
            'url' => $planosCanonical,
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($planosTitle) ?></title>
    <meta name="description" content="<?= e($planosDescription) ?>">
    <link rel="canonical" href="<?= e($planosCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($planosTitle) ?>">
    <meta property="og:description" content="<?= e($planosDescription) ?>">
    <meta property="og:url" content="<?= e($planosCanonical) ?>">
    <meta property="og:image" content="<?= e(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($planosTitle) ?>">
    <meta name="twitter:description" content="<?= e($planosDescription) ?>">
    <meta name="twitter:image" content="<?= e(app_url('img/preview.png')) ?>">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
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
                    <button type="button" class="button secondary plan-cta" disabled style="border-color:#2b3932;color:#93a69c;background:#0e1512;cursor:not-allowed;">Plano atual</button>
                <?php endif; ?>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li><?= e($freeTrackingLabel) ?></li>
                    <li>Definir data de expiração</li>
                    <li>Definir senha de acesso</li>
                    <li>Gerar QRCODE</li>
                </ul>
            </div>
            <div class="card plan-card plan-premium">
                <h3>Conta premium</h3>
                <p class="plan-price"><?= e($premiumPrice) ?></p>
                <?php if (!$usuario): ?>
                    <a class="button plan-cta" href="index.php?page=cadastro">Criar conta e assinar</a>
                <?php elseif ($planoAtual === 'premium'): ?>
                    <button type="button" class="button secondary plan-cta" disabled style="border-color:#2b3932;color:#93a69c;background:#0e1512;cursor:not-allowed;">Plano atual</button>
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
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>