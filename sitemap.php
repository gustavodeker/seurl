<?php
# Sitemap gerado dinamicamente (sem bootstrap de DB para não travar o cache de infra).
function seurl_sitemap_url($path = '')
{
    $base = getenv('APP_BASE_URL') ?: 'https://seurl.com.br';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function seurl_sitemap_esc($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

header('Content-Type: application/xml; charset=utf-8');

$pages = [
    ['loc' => seurl_sitemap_url(''), 'lastmod' => '2026-09-15', 'freq' => 'weekly', 'prio' => '1.0'],
    ['loc' => seurl_sitemap_url('index.php?page=planos'), 'lastmod' => '2026-09-15', 'freq' => 'monthly', 'prio' => '0.8'],
    ['loc' => seurl_sitemap_url('blog'), 'lastmod' => '2026-09-15', 'freq' => 'weekly', 'prio' => '0.9'],
    ['loc' => seurl_sitemap_url('index.php?page=sobre'), 'lastmod' => '2026-09-15', 'freq' => 'yearly', 'prio' => '0.5'],
    ['loc' => seurl_sitemap_url('index.php?page=contato'), 'lastmod' => '2026-09-15', 'freq' => 'yearly', 'prio' => '0.5'],
    ['loc' => seurl_sitemap_url('index.php?page=termos'), 'lastmod' => '2026-09-15', 'freq' => 'yearly', 'prio' => '0.3'],
    ['loc' => seurl_sitemap_url('index.php?page=privacidade'), 'lastmod' => '2026-09-15', 'freq' => 'yearly', 'prio' => '0.3'],
];

$manifestPath = __DIR__ . '/web/blog/posts/posts-meta.php';
if (file_exists($manifestPath)) {
    include $manifestPath;
    if (isset($BLOG_POSTS) && is_array($BLOG_POSTS)) {
        foreach ($BLOG_POSTS as $slug => $meta) {
            $pages[] = [
                'loc' => seurl_sitemap_url('blog/' . $slug),
                'lastmod' => $meta['modificado'] ?? $meta['data'] ?? '2026-09-15',
                'freq' => 'monthly',
                'prio' => '0.7',
            ];
        }
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p): ?>
  <url>
    <loc><?= seurl_sitemap_esc($p['loc']) ?></loc>
    <lastmod><?= seurl_sitemap_esc($p['lastmod']) ?></lastmod>
    <changefreq><?= seurl_sitemap_esc($p['freq']) ?></changefreq>
    <priority><?= seurl_sitemap_esc($p['prio']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>