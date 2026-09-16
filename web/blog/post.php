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
    $others = array_filter($BLOG_POSTS, function ($slug) use ($currentSlug) {
        return $slug !== $currentSlug;
    }, ARRAY_FILTER_USE_KEY);
    shuffle($others);
    return array_slice($others, 0, 3, true);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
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
    <link rel="stylesheet" href="/web/blog/posts/posts.css?v=2">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/ld+json"><?= json_encode($breadcrumbLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>

<div class="blog-container">
    <nav class="blog-breadcrumb" aria-label="Trilha de navegação">
        <a href="/">Início</a>
        <span>›</span>
        <a href="/blog">Blog</a>
    </nav>
    <a href="/blog" class="blog-voltar">← Voltar para o blog</a>

    <?php include __DIR__ . '/posts/' . $slug . '.php'; ?>

    <div class="blog-related" style="margin-top:32px;">
        <h2 style="font-size:20px;">Leia também</h2>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px;">
            <?php foreach (blog_related_posts($slug) as $relSlug => $relPost): ?>
                <li><a href="/blog/<?= blog_seo_esc($relSlug) ?>"><?= blog_seo_esc($relPost['titulo']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>