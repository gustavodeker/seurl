<?php
function seurl_404_esc($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$notFoundTitle = 'Página não encontrada (404) – Seurl';
$notFoundDescription = 'A página que você procura não foi encontrada.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= seurl_404_esc($notFoundTitle) ?></title>
    <meta name="description" content="<?= seurl_404_esc($notFoundDescription) ?>">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel">
            <h1>404</h1>
            <p>Página não encontrada.</p>
            <p style="margin-top:16px;"><a href="/" style="color:#16a34a;">Voltar para a página inicial</a></p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>