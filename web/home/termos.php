<?php
include __DIR__ . '/../../config/auth.php';

$termosTitle = 'Termos de Uso – Seurl';
$termosDescription = 'Termos e condições de uso do encurtador de URL Seurl.';
$termosCanonical = app_url('index.php?page=termos');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($termosTitle) ?></title>
    <meta name="description" content="<?= e($termosDescription) ?>">
    <link rel="canonical" href="<?= e($termosCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($termosTitle) ?>">
    <meta property="og:description" content="<?= e($termosDescription) ?>">
    <meta property="og:url" content="<?= e($termosCanonical) ?>">
    <meta name="twitter:card" content="summary_large_image">
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel">
            <h1>Termos de Uso</h1>
            <p>Última atualização: setembro de 2026.</p>

            <h2>1. Aceitação dos termos</h2>
            <p>Ao acessar ou utilizar o Seurl, você concorda com estes Termos de Uso. Se você não concordar, não utilize o serviço.</p>

            <h2>2. O serviço</h2>
            <p>O Seurl permite encurtar URLs, gerar QR Codes e, para usuários cadastrados, acompanhar métricas de cliques. O serviço é oferecido "como está" e pode ser alterado ou descontinuado a qualquer momento.</p>

            <h2>3. Contas e responsabilidade</h2>
            <ul>
                <li>Você é responsável por manter a confidencialidade da sua senha;</li>
                <li>Você é responsável por todo conteúdo e destino dos links que criar;</li>
                <li>É proibido usar o serviço para distribuir conteúdo ilegal, malware ou spam;</li>
                <li>Links que violem estes termos podem ser removidos sem aviso prévio.</li>
            </ul>

            <h2>4. Links anônimos</h2>
            <p>Links criados anonimamente não são rastreados e podem ser removidos se usados de forma abusiva ou indevida.</p>

            <h2>5. Planos e pagamentos</h2>
            <p>O plano premium é pago por assinatura via Mercado Pago. A cobrança é recorrente até o cancelamento, que pode ser feito a qualquer momento nas configurações da conta. Reembolsos seguem a política do processador de pagamento.</p>

            <h2>6. Limitação de responsabilidade</h2>
            <p>O Seurl não se responsabiliza por danos diretos ou indiretos decorrentes do uso do serviço, incluindo indisponibilidade, falhas de redirecionamento ou indisponibilidade dos links criados.</p>

            <h2>7. Alterações destes termos</h2>
            <p>Podemos atualizar estes Termos periodicamente. Alterações relevantes serão anunciadas no site. O uso continuado do serviço após a alteração implica aceitação.</p>

            <h2>8. Contato</h2>
            <p>Para dúvidas sobre estes termos, envie e-mail para <strong>contato@seurl.com.br</strong>.</p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>