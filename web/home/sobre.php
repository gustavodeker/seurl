<?php
include __DIR__ . '/../../config/auth.php';

$sobreTitle = 'Sobre o Seurl – Encurtador de URL com métricas';
$sobreDescription = 'Conheça o Seurl, a ferramenta gratuita de encurtamento de URLs com QR Code, rastreamento de cliques e gestão de links para marketing digital.';
$sobreCanonical = app_url('index.php?page=sobre');

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    'name' => 'Sobre o Seurl',
    'description' => $sobreDescription,
    'url' => $sobreCanonical,
    'publisher' => ['@type' => 'Organization', 'name' => 'Seurl', 'url' => app_url('')],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($sobreTitle) ?></title>
    <meta name="description" content="<?= e($sobreDescription) ?>">
    <link rel="canonical" href="<?= e($sobreCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($sobreTitle) ?>">
    <meta property="og:description" content="<?= e($sobreDescription) ?>">
    <meta property="og:url" content="<?= e($sobreCanonical) ?>">
    <meta property="og:image" content="<?= e(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel">
            <h1>Sobre o Seurl</h1>
            <p>O Seurl é um encurtador de URL gratuito e rápido, criado para simplificar o compartilhamento de links no dia a dia.</p>
            <p>Nosso objetivo é oferecer uma ferramenta completa: links curtos limpos, QR Codes, senha de acesso, data de expiração e acompanhamento de cliques — sem complicação.</p>
            <h2>O que oferecemos</h2>
            <ul>
                <li>Encurtamento de links ilimitado;</li>
                <li>Rastreamento de cliques com gráficos; </li>
                <li>QR Code para cada link;</li>
                <li>Proteção por senha e expiração;</li>
                <li>Conta grátis e plano premium com recursos avançados.</li>
            </ul>
            <p>Quer saber mais sobre links curtos? Leia artigos no <a href="/blog">nosso blog</a>.</p>
            <p><a href="index.php?page=cadastro">Crie sua conta grátis</a> e comece agora mesmo.</p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>