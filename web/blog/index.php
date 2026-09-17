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

$blogTotal = count($BLOG_POSTS);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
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
    <link rel="stylesheet" href="/web/blog/blog.css?v=6">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>

<main class="main blog-main">
    <div class="blog-container">
        <header class="blog-hero">
            <h1>Blog do Seurl</h1>
            <p><?= blog_index_esc($blogPageDescription) ?></p>
            <span class="blog-hero-count"><?= (int) $blogTotal ?> artigos</span>
        </header>

        <ul class="blog-grid">
            <?php foreach ($BLOG_POSTS as $slug => $meta): ?>
                <li class="blog-card">
                    <div class="blog-card-top">
                        <span class="blog-card-tag"><?= blog_index_esc($meta['palavras'][0] ?? 'Blog') ?></span>
                        <span class="blog-card-date"><?= blog_index_esc(blog_format_br_date($meta['data'])) ?></span>
                    </div>
                    <h2 class="blog-card-title">
                        <a href="/blog/<?= blog_index_esc($slug) ?>"><?= blog_index_esc($meta['titulo']) ?></a>
                    </h2>
                    <p class="blog-card-desc"><?= blog_index_esc($meta['descricao']) ?></p>
                    <div class="blog-card-foot">
                        <span class="blog-card-read"><?= blog_index_esc((int) ($meta['leitura'] ?? 4)) ?> min de leitura</span>
                        <a class="blog-card-link" href="/blog/<?= blog_index_esc($slug) ?>">Ler artigo &rarr;</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>