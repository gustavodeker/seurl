<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>Blog do Seurl – Dicas sobre URLs, Marketing e Tecnologia</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Artigos e conteúdos sobre encurtadores de URL, marketing digital e uso de links curtos.">
    <meta name="keywords" content="encurtador de url, encurtar link, url curta, criar link curto, short url, encurtador grátis, reduzir link, link curto">
    <meta property="og:title" content="Seurl - Encurtador de URL grátis e rápido">
    <meta property="og:description" content="Transforme links longos em URLs curtas com um clique. Simples, rápido e gratuito.">
    <meta property="og:url" content="https://seurl.com.br">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://seurl.com.br/img/preview.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Seurl - Encurtador de URL rápido e gratuito">
    <meta name="twitter:description" content="Crie links curtos com facilidade. Ideal para redes sociais e marketing.">
    <meta name="twitter:image" content="https://seurl.com.br/img/preview.png">
    <link rel="canonical" href="https://seurl.com.br/">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3466347027463110"
        crossorigin="anonymous"></script>

    <link rel="stylesheet" href="/web/blog/blog.css">
</head>

<?php include($_SERVER["DOCUMENT_ROOT"] . "/web/header.php"); ?>

<?php
$posts = [
    [
        "titulo" => "O que é um encurtador de URL? Entenda de forma simples",
        "slug" => "o-que-e-um-encurtador-de-url",
        "descricao" => "Aprenda o que é um encurtador de URL, como funciona e por que ele é essencial para quem compartilha links."
    ],
    [
        "titulo" => "Como encurtar links corretamente e evitar erros comuns",
        "slug" => "como-encurtar-links-corretamente",
        "descricao" => "Veja boas práticas para encurtar URLs sem problemas, garantindo segurança, estabilidade e compatibilidade."
    ],
    [
        "titulo" => "Como usar URLs curtas no marketing digital",
        "slug" => "urls-curtas-no-marketing-digital",
        "descricao" => "Entenda como links curtos aumentam o alcance, melhoram a taxa de cliques e otimizam campanhas."
    ],
    [
        "titulo" => "Como usar links curtos nas redes sociais para aumentar o engajamento",
        "slug" => "links-curtos-redes-sociais",
        "descricao" => "Aprenda a melhorar o engajamento no Instagram, TikTok e outras redes usando URLs curtas."
    ],
    [
        "titulo" => "Como medir cliques de um link curto",
        "slug" => "medir-cliques-link-curto",
        "descricao" => "Entenda como acompanhar cliques e interpretar métricas para melhorar resultados."
    ],
    [
        "titulo" => "URLs curtas ajudam no SEO? Entenda a verdade",
        "slug" => "url-curta-seo",
        "descricao" => "Saiba se URLs curtas influenciam no SEO e descubra seus impactos em campanhas digitais."
    ],
    [
        "titulo" => "Como usar links curtos em campanhas de WhatsApp e Telegram",
        "slug" => "link-curto-whatsapp",
        "descricao" => "Veja como melhorar campanhas e conversões no WhatsApp usando URLs curtas."
    ],
    [
        "titulo" => "Erros comuns ao encurtar links e como evitar",
        "slug" => "erros-ao-encurtar-links",
        "descricao" => "Conheça os erros mais comuns ao encurtar links e como preveni-los."
    ],
    [
        "titulo" => "Quando NÃO usar um link curto",
        "slug" => "quando-nao-usar-link-curto",
        "descricao" => "Veja situações em que é melhor usar o link original em vez de uma URL curta."
    ],
    [
        "titulo" => "Por que usar links curtos com QR Code",
        "slug" => "link-curto-qr-code",
        "descricao" => "Descubra como URLs curtas melhoram QR Codes e permitem rastreamento."
    ],
];

?>

<body>

    <div class="blog-container">

        <h1>Blog do Seurl</h1>
        <p>Conteúdos sobre links, tecnologia, produtividade e marketing digital.</p>

        <ul class="blog-list">
            <?php foreach ($posts as $p): ?>
                <li>
                    <h2><a href="/blog/<?= $p["slug"] ?>"><?= $p["titulo"] ?></a></h2>
                    <p><?= $p["descricao"] ?></p>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>

</body>

</html>