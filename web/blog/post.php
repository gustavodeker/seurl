<?php
include __DIR__ . '/../../config/auth.php';
include __DIR__ . '/posts/posts-meta.php';

$slug = trim((string) query('post', ''));
$post = $BLOG_POSTS[$slug] ?? null;

if (!$post) {
    http_response_code(404);
    include __DIR__ . '/../404/404.php';
    exit;
}

$postTitle = $post['titulo'];
$postDescription = $post['descricao'];
$postCanonical = app_url('blog/' . $slug);
$postUrl = $postCanonical;
$postDate = $post['data'] ?? '';
$postModified = $post['modificado'] ?? $postDate;
$postAuthor = $post['autor'] ?? 'Equipe Seurl';
$postTags = $post['palavras'] ?? [];

function blog_seo_esc($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $postTitle,
    'description' => $postDescription,
    'url' => $postCanonical,
    'datePublished' => $postDate,
    'dateModified' => $postModified,
    'author' => ['@type' => 'Organization', 'name' => $postAuthor, 'url' => app_url('')],
    'publisher' => ['@type' => 'Organization', 'name' => 'Seurl', 'url' => app_url('')],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $postCanonical],
    'image' => app_url('img/preview.png'),
    'keywords' => implode(', ', $postTags),
];
$breadcrumbLd = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => app_url('')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => app_url('blog')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $postTitle, 'item' => $postCanonical],
    ],
];

function blog_related_posts($currentSlug)
{
    global $BLOG_POSTS;
    $others = array_keys(array_diff_key($BLOG_POSTS, [$currentSlug => true]));
    shuffle($others);
    $related = [];
    foreach (array_slice($others, 0, 3) as $relSlug) {
        $related[$relSlug] = $BLOG_POSTS[$relSlug];
    }
    return $related;
}

function blog_post_neighbors($currentSlug)
{
    global $BLOG_POSTS;
    $ordered = $BLOG_POSTS;
    uasort($ordered, function ($a, $b) {
        return strcmp($a['data'], $b['data']);
    });
    $slugs = array_keys($ordered);
    $idx = array_search($currentSlug, $slugs, true);
    if ($idx === false) {
        return ['prev' => null, 'next' => null];
    }
    return [
        'prev' => ($idx > 0) ? $slugs[$idx - 1] : null,
        'next' => ($idx < count($slugs) - 1) ? $slugs[$idx + 1] : null,
    ];
}

$neighbors = blog_post_neighbors($slug);
$prevPost = $neighbors['prev'] ? $BLOG_POSTS[$neighbors['prev']] : null;
$nextPost = $neighbors['next'] ? $BLOG_POSTS[$neighbors['next']] : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= blog_seo_esc($postTitle) ?> | Blog Seurl</title>
    <meta name="description" content="<?= blog_seo_esc($postDescription) ?>">
    <link rel="canonical" href="<?= blog_seo_esc($postCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= blog_seo_esc($postTitle) ?>">
    <meta property="og:description" content="<?= blog_seo_esc($postDescription) ?>">
    <meta property="og:url" content="<?= blog_seo_esc($postCanonical) ?>">
    <meta property="og:image" content="<?= blog_seo_esc(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= blog_seo_esc($postTitle) ?>">
    <meta name="twitter:description" content="<?= blog_seo_esc($postDescription) ?>">
    <meta name="twitter:image" content="<?= blog_seo_esc(app_url('img/preview.png')) ?>">
    <meta property="article:published_time" content="<?= blog_seo_esc($postDate) ?>">
    <meta property="article:modified_time" content="<?= blog_seo_esc($postModified) ?>">
    <link rel="stylesheet" href="/web/blog/posts/posts.css?v=6">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/ld+json"><?= json_encode($breadcrumbLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>

<div class="blog-container">
    <nav class="blog-breadcrumb" aria-label="Trilha de navegação">
        <a href="/">Início</a>
        <span>/</span>
        <a href="/blog">Blog</a>
        <span>/</span>
        <span aria-current="page"><?= blog_seo_esc($postTitle) ?></span>
    </nav>
    <a href="/blog" class="blog-voltar">← Voltar para o blog</a>

    <article class="blog-article">
        <?php include __DIR__ . '/posts/' . $slug . '.php'; ?>
    </article>

    <nav class="post-nav" aria-label="Navegação entre artigos">
        <?php if ($prevPost): ?>
            <a class="post-nav-link post-nav-prev" href="/blog/<?= blog_seo_esc($neighbors['prev']) ?>">
                <span class="post-nav-label">← Anterior</span>
                <strong><?= blog_seo_esc($prevPost['titulo']) ?></strong>
            </a>
        <?php else: ?>
            <span class="post-nav-spacer" aria-hidden="true"></span>
        <?php endif; ?>
        <?php if ($nextPost): ?>
            <a class="post-nav-link post-nav-next" href="/blog/<?= blog_seo_esc($neighbors['next']) ?>">
                <span class="post-nav-label">Próximo →</span>
                <strong><?= blog_seo_esc($nextPost['titulo']) ?></strong>
            </a>
        <?php endif; ?>
    </nav>

    <div class="blog-related">
        <h2>Leia também</h2>
        <div class="blog-related-grid">
            <?php foreach (blog_related_posts($slug) as $relSlug => $relPost): ?>
                <a class="blog-related-card" href="/blog/<?= blog_seo_esc($relSlug) ?>">
                    <span class="blog-related-meta"><?= blog_seo_esc(blog_format_br_date($relPost['data'])) ?> · <?= blog_seo_esc((int) ($relPost['leitura'] ?? 4)) ?> min</span>
                    <strong><?= blog_seo_esc($relPost['titulo']) ?></strong>
                    <span class="blog-related-go">Ler artigo &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <aside class="blog-cta">
        <div class="blog-cta-text">
            <strong>Encurte seus links agora, grátis</strong>
            <p>Crie links curtos em segundos, gere QR Code e acompanhe os cliques sem criar conta.</p>
        </div>
        <a class="blog-cta-btn" href="/">Encurtar link</a>
    </aside>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>