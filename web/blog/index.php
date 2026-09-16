<?php
include __DIR__ . '/../../config/auth.php';
include __DIR__ . '/posts/posts-meta.php';

$blogPageTitle = 'Blog do Seurl – Dicas de URLs, Links Curtos e Marketing';
$blogPageDescription = 'Artigos e guias sobre encurtadores de URL, marketing digital, links curtos, SEO, QR Codes e estratégias de compartilhamento.';
$blogCanonical = app_url('blog');

function blog_index_esc($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'Blog do Seurl',
    'description' => $blogPageDescription,
    'url' => $blogCanonical,
    'publisher' => ['@type' => 'Organization', 'name' => 'Seurl', 'url' => app_url('')],
    'image' => app_url('img/preview.png'),
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= blog_index_esc($blogPageTitle) ?></title>
    <meta name="description" content="<?= blog_index_esc($blogPageDescription) ?>">
    <link rel="canonical" href="<?= blog_index_esc($blogCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= blog_index_esc($blogPageTitle) ?>">
    <meta property="og:description" content="<?= blog_index_esc($blogPageDescription) ?>">
    <meta property="og:url" content="<?= blog_index_esc($blogCanonical) ?>">
    <meta property="og:image" content="<?= blog_index_esc(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= blog_index_esc($blogPageTitle) ?>">
    <meta name="twitter:description" content="<?= blog_index_esc($blogPageDescription) ?>">
    <meta name="twitter:image" content="<?= blog_index_esc(app_url('img/preview.png')) ?>">
    <link rel="stylesheet" href="/web/blog/blog.css">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>

<div class="blog-container">
    <h1>Blog do Seurl</h1>
    <p>Conteúdos sobre links, tecnologia, produtividade e marketing digital.</p>

    <ul class="blog-list">
        <?php foreach ($BLOG_POSTS as $slug => $meta): ?>
            <li>
                <h2><a href="/blog/<?= blog_index_esc($slug) ?>"><?= blog_index_esc($meta['titulo']) ?></a></h2>
                <p><?= blog_index_esc($meta['descricao']) ?></p>
                <p style="font-size:13px;color:#93a69c;margin-top:4px;">Publicado em <?= blog_index_esc($meta['data']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>