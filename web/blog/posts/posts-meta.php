<?php
# ============================================
# Manifesto de posts do blog (fonte única)
# Usado por: blog/index.php, blog/post.php, sitemap.php
# ============================================
$BLOG_POSTS = [
    'o-que-e-um-encurtador-de-url' => [
        'titulo' => 'O que é um encurtador de URL? Entenda de forma simples',
        'descricao' => 'Descubra o que é um encurtador de URL, como ele funciona, quais as vantagens em usar links curtos e quando vale a pena adotar essa ferramenta.',
        'data' => '2025-03-10',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['encurtador de URL', 'link curto', 'URL curta', 'encurtar link'],
        'leitura' => 5,
    ],
    'como-encurtar-links-corretamente' => [
        'titulo' => 'Como encurtar links corretamente e evitar erros comuns',
        'descricao' => 'Aprenda o passo a passo para encurtar links do jeito certo: escolha o encurtador, teste o redirecionamento e mantenha dados das suas campanhas.',
        'data' => '2025-04-02',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['encurtar link', 'como encurtar url', 'link curto', 'encurtador de URL'],
        'leitura' => 5,
    ],
    'urls-curtas-no-marketing-digital' => [
        'titulo' => 'Como usar URLs curtas no marketing digital',
        'descricao' => 'Veja como links curtos aumentam o alcance, melhoram a taxa de cliques e otimizam campanhas de marketing digital em qualquer canal.',
        'data' => '2025-05-14',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['url curta marketing', 'encurtar link campanha', 'link curto marketing digital'],
        'leitura' => 5,
    ],
    'links-curtos-redes-sociais' => [
        'titulo' => 'Como usar links curtos nas redes sociais para aumentar o engajamento',
        'descricao' => 'Aprenda a usar URLs curtas no Instagram, TikTok, Facebook e X (Twitter) para melhorar o engajamento e economizar caracteres.',
        'data' => '2025-06-08',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['link curto redes sociais', 'encurtar link instagram', 'url curta tiktok'],
        'leitura' => 5,
    ],
    'medir-cliques-link-curto' => [
        'titulo' => 'Como medir cliques de um link curto e interpretar métricas',
        'descricao' => 'Entenda como acompanhar cliques de links curtos, ler as métricas certas e usar os dados para melhorar campanhas.',
        'data' => '2025-07-19',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['medir cliques link', 'métricas link curto', 'rastrear cliques url'],
        'leitura' => 5,
    ],
    'url-curta-seo' => [
        'titulo' => 'URLs curtas ajudam no SEO? Entenda a verdade',
        'descricao' => 'Saiba se links curtos (302 ou 301) afetam o SEO, o que o Google diz sobre encurtadores e como ganhar autoridade com links curtos.',
        'data' => '2025-08-05',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['url curta seo', 'encurtador seo', 'link curto google'],
        'leitura' => 5,
    ],
    'link-curto-whatsapp' => [
        'titulo' => 'Como usar links curtos em campanhas de WhatsApp e Telegram',
        'descricao' => 'Veja como URLs curtas aumentam conversão e experiência em campanhas de WhatsApp, Telegram e listas de transmissão.',
        'data' => '2025-09-12',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['link curto whatsapp', 'encurtar url whatsapp', 'link curto telegram'],
        'leitura' => 5,
    ],
    'erros-ao-encurtar-links' => [
        'titulo' => 'Erros comuns ao encurtar links e como evitar',
        'descricao' => 'Conheça os erros mais comuns ao encurtar links, como links quebrados, falta de rastreamento e troca de encurtador, e aprenda a evitá-los.',
        'data' => '2025-10-03',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['erros encurtar link', 'link quebrado', 'encurtador problemas'],
        'leitura' => 5,
    ],
    'quando-nao-usar-link-curto' => [
        'titulo' => 'Quando NÃO usar um link curto',
        'descricao' => 'Saiba em quais situações é melhor usar a URL original em vez de um link curto: impressos, conteúdo crítico e mais.',
        'data' => '2025-11-07',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['quando não usar link curto', 'url original', 'link curto desvantagens'],
        'leitura' => 5,
    ],
    'link-curto-qr-code' => [
        'titulo' => 'Por que usar links curtos com QR Code',
        'descricao' => 'Descubra como URLs curtas melhoram QR Codes, reduzem erros de leitura e permitem rastrear escaneamentos e campanhas offline.',
        'data' => '2025-12-15',
        'modificado' => '2026-09-15',
        'autor' => 'Equipe Seurl',
        'palavras' => ['link curto qr code', 'qr code url curta', 'rastrear qr code'],
        'leitura' => 5,
    ],
];

if (!function_exists('blog_format_br_date')) {
    function blog_format_br_date($isoDate)
    {
        $ts = strtotime((string) $isoDate);
        if (!$ts) {
            return (string) $isoDate;
        }
        $meses = [
            1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril',
            5 => 'maio', 6 => 'junho', 7 => 'julho', 8 => 'agosto',
            9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro',
        ];
        return date('j', $ts) . ' de ' . $meses[(int) date('n', $ts)] . ' de ' . date('Y', $ts);
    }
}