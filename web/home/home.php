<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
if ($usuario) {
    include __DIR__ . '/home-logado.php';
    return;
}

$homeTitle = 'Seurl – Encurtador de URL grátis, rápido e com métricas';
$homeDescription = 'Encurte links longos gratuitamente com o Seurl. Ferramenta simples e rápida com QR Code, rastreamento de cliques, senhas e data de expiração.';
$homeCanonical = app_url('');

$jsonLdWebSite = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Seurl',
    'url' => $homeCanonical,
    'description' => $homeDescription,
];
$jsonLdOrg = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Seurl',
    'url' => $homeCanonical,
    'logo' => $homeCanonical . 'img/preview.png',
    'description' => 'Encurtador de URL com métricas, QR Code e gestão de links para marketing digital.',
];
$jsonLdFAQ = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        ['@type' => 'Question', 'name' => 'O que é um encurtador de URL?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Um encurtador de URL converte links longos em versões menores, mais limpas e fáceis de compartilhar.']],
        ['@type' => 'Question', 'name' => 'Quando usar links curtos?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Campanhas digitais, redes sociais, WhatsApp, vídeos, QR Codes, e-mails e materiais impressos.']],
        ['@type' => 'Question', 'name' => 'Como funciona no Seurl?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Usuários anônimos criam links simples. Contas grátis e premium liberam recursos extras conforme o plano.']],
    ],
];

$linkGerado = null;

if (is_post()) {
    [$linkGerado, $error] = create_link(['urldestino' => input('url', '')], null);
    if ($error) {
        flash('error', $error);
    } else {
        flash('success', 'Link gerado com sucesso.');
    }
}

$messages = consume_flash();
$premiumPrice = plan_price_display('premium');
$freeTrackingLabel = plan_public_tracking_label('gratis');
$premiumTrackingLabel = plan_public_tracking_label('premium');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($homeTitle) ?></title>
    <meta name="description" content="<?= e($homeDescription) ?>">
    <link rel="canonical" href="<?= e($homeCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($homeTitle) ?>">
    <meta property="og:description" content="<?= e($homeDescription) ?>">
    <meta property="og:url" content="<?= e($homeCanonical) ?>">
    <meta property="og:image" content="<?= e(app_url('img/preview.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($homeTitle) ?>">
    <meta name="twitter:description" content="<?= e($homeDescription) ?>">
    <meta name="twitter:image" content="<?= e(app_url('img/preview.png')) ?>">
    <script src="https://cdn.jsdelivr.net/npm/echarts@5/dist/echarts.min.js" defer></script>
    <script type="application/ld+json"><?= json_encode($jsonLdWebSite, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/ld+json"><?= json_encode($jsonLdOrg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script type="application/ld+json"><?= json_encode($jsonLdFAQ, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main home-main">
    <div class="container grid">
        <section class="hero">
            <div class="hero-intro">
                <h1>Encurtador de URL Seurl</h1>
                <p>Encurte links longos gratuitamente e transforme URLs extensas em versões curtas, rápidas e simples de compartilhar.</p>
            </div>
            <div class="card">
                <h2>Link anônimo simples</h2>
                <?php foreach ($messages as $message): ?>
                    <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
                <?php endforeach; ?>
                <form method="post" class="grid">
                    <?= csrf_field() ?>
                    <div>
                        <label>URL de destino</label>
                        <input type="url" name="url" placeholder="Digite ou cole a URL para encurtar" maxlength="2048" required>
                    </div>
                    <button type="submit">Encurtar</button>
                </form>
            </div>
        </section>

<section class="panel grid grid-2 public-charts">
            <div class="card">
                <p id="totalClicksTitle">Cliques recentes</p>
                <div class="canvas-wrap"><div id="publicClicks" class="echarts-box"></div></div>
            </div>
            <div class="card">
                <p id="totalLinksTitle">Encurtamentos recentes</p>
                <div class="canvas-wrap"><div id="publicLinks" class="echarts-box"></div></div>
            </div>
            <div class="card">
                <p>Cliques por cidade (top 5)</p>
                <div class="canvas-wrap"><div id="publicClicksCityTop" class="echarts-box"></div></div>
            </div>
            <div class="card">
                <p>Encurtamentos por cidade (top 5)</p>
                <div class="canvas-wrap"><div id="publicLinksCityTop" class="echarts-box"></div></div>
            </div>
        </section>

        <section class="grid grid-3 plans-comparison">
            <div class="card plan-card">
                <h3>Anônimo</h3>
                <p class="plan-group">Encurtamento</p>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li>Links sem acompanhamento</li>
                </ul>
            </div>
            <div class="card plan-card">
                <h3>Conta grátis</h3>
                <p class="plan-price">R$ 0,00</p>
                <a class="button plan-cta" href="index.php?page=cadastro">Cadastrar-se</a>
                <p class="plan-group">Encurtamento</p>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li><?= e($freeTrackingLabel) ?></li>
                    <li>Definir data de expiração</li>
                    <li>Definir senha de acesso</li>
                    <li>Gerar QRCODE</li>
                </ul>
                <p class="plan-group">Acompanhamento</p>
                <ul class="plan-list">
                    <li>Número total de acessos</li>
                    <li>Número de acessos por aplicativos (WhatsApp, YouTube, Facebook, Instagram e outros)</li>
                    <li>Número de acessos por dia, semana e mês</li>
                </ul>
            </div>
            <div class="card plan-card plan-premium">
                <h3>Conta premium</h3>
                <p class="plan-price"><?= e($premiumPrice) ?></p>
                <a class="button plan-cta" href="index.php?page=cadastro">Criar conta e assinar</a>
                <p class="plan-group">Encurtamento</p>
                <ul class="plan-list">
                    <li>Links simples ilimitados</li>
                    <li><?= e($premiumTrackingLabel) ?></li>
                    <li>Definir data de expiração</li>
                    <li>Definir senha de acesso</li>
                    <li>Gerar QRCODE</li>
                    <li>Definir categorias para organização</li>
                    <li>Links personalizados</li>
                    <li>Edição de URL destino mantendo o URL encurtado</li>
                </ul>
                <p class="plan-group">Acompanhamento</p>
                <ul class="plan-list">
                    <li>Número total de acessos</li>
                    <li>Número de acessos por aplicativos (WhatsApp, YouTube, Facebook, Instagram e outros)</li>
                    <li>Número de acessos por dia, semana e mês</li>
                    <li>Gráficos de números de acesso</li>
                    <li>Gráfico de picos de acesso por horário</li>
                    <li>Métricas por categorias</li>
                </ul>
            </div>
        </section>

<section class="panel">
            <h2 style="margin:0 0 6px;">Perguntas frequentes</h2>
            <div class="faq-list">
                <details class="faq-item">
                    <summary>O que é um encurtador de URL?</summary>
                    <p class="faq-body">Um encurtador de URL converte links longos em versões menores, mais limpas e fáceis de compartilhar.</p>
                </details>
                <details class="faq-item">
                    <summary>Quando usar links curtos?</summary>
                    <p class="faq-body">Campanhas digitais, redes sociais, WhatsApp, vídeos, QR Codes, e-mails e materiais impressos.</p>
                </details>
                <details class="faq-item">
                    <summary>Como funciona no Seurl?</summary>
                    <p class="faq-body">Usuários anônimos criam links simples. Contas grátis e premium liberam recursos extras conforme o plano.</p>
                </details>
            </div>
        </section>
    </div>
</main>
<?php if ($linkGerado): ?>
    <div class="result-modal-overlay" id="result-modal-overlay" aria-hidden="false">
        <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="result-modal-title">
            <button type="button" class="result-modal-close" id="result-modal-close" aria-label="Fechar">&times;</button>
            <h3 id="result-modal-title">Link encurtado</h3>
            <div class="result-link-actions">
                <a class="code" href="<?= e(build_short_url($linkGerado['url'])) ?>" target="_blank"><?= e(build_short_url($linkGerado['url'])) ?></a>
                <button type="button" class="result-mini-btn" id="copy-short-link" data-copy-text="<?= e(build_short_url($linkGerado['url'])) ?>">Copiar</button>
            </div>
        </div>
    </div>
<?php endif; ?>
<script>
async function loadPublicCharts() {
    const response = await fetch('web/home/charts_data.php');
    if (!response.ok) return;
    const data = await response.json();

    const valueLabelSize = (type) => (type === 'pie' ? 12 : 11);
    const tickColor = (chart) => {
        chart.setOption({ textStyle: { color: '#d6e6dc' } });
    };

    const clicksChart = echarts.init(document.getElementById('publicClicks'));
    tickColor(clicksChart);
    clicksChart.setOption({
        tooltip: { trigger: 'axis' },
        grid: { left: 40, right: 16, top: 24, bottom: 28 },
        xAxis: { type: 'category', data: data.cc7.datas, axisLabel: { color: '#a9bcb0' } },
        yAxis: { type: 'value', minInterval: 1, axisLabel: { color: '#a9bcb0' }, splitLine: { lineStyle: { color: '#22302a' } } },
        series: [{
            type: 'line',
            data: data.cc7.contagens,
            smooth: true,
            symbolSize: 6,
            lineStyle: { color: '#34d399', width: 2 },
            itemStyle: { color: '#34d399', borderColor: '#0e9f6e' },
            areaStyle: { color: 'rgba(52,211,153,0.18)' },
            label: { show: true, position: 'top', fontSize: valueLabelSize('line'), color: '#d6e6dc', fontWeight: 700 }
        }]
    });

    const linksChart = echarts.init(document.getElementById('publicLinks'));
    tickColor(linksChart);
    linksChart.setOption({
        tooltip: { trigger: 'axis' },
        grid: { left: 40, right: 16, top: 24, bottom: 28 },
        xAxis: { type: 'category', data: data.e7.datas, axisLabel: { color: '#a9bcb0' } },
        yAxis: { type: 'value', minInterval: 1, axisLabel: { color: '#a9bcb0' }, splitLine: { lineStyle: { color: '#22302a' } } },
        series: [{
            type: 'bar',
            data: data.e7.contagens,
            itemStyle: { color: '#3b82f6', borderColor: '#1d4ed8', borderWidth: 1, borderRadius: [3, 3, 0, 0] },
            barMaxWidth: 40,
            label: { show: true, position: 'top', fontSize: valueLabelSize('bar'), color: '#d6e6dc', fontWeight: 700 }
        }]
    });

    const totalClicksTitle = document.getElementById('totalClicksTitle');
    if (totalClicksTitle) {
        animateCount(totalClicksTitle, 'Cliques recentes - Total: ', data.total_clicks || 0);
    }

    const totalLinksTitle = document.getElementById('totalLinksTitle');
    if (totalLinksTitle) {
        animateCount(totalLinksTitle, 'Encurtamentos recentes - Total: ', data.total_links || 0);
    }

    const clicksCityChart = echarts.init(document.getElementById('publicClicksCityTop'));
    tickColor(clicksCityChart);
    clicksCityChart.setOption({
        tooltip: { trigger: 'item' },
        series: [{
            type: 'pie',
            radius: ['48%', '70%'],
            avoidLabelOverlap: true,
            itemStyle: { borderColor: '#121a16', borderWidth: 2 },
            label: { show: true, fontSize: valueLabelSize('pie'), color: '#d6e6dc', fontWeight: 700, formatter: '{b}\n{c}' },
            data: data.cidades_clicks_top5.labels.map((label, index) => ({
                name: label,
                value: data.cidades_clicks_top5.valores[index],
                itemStyle: {
                    color: ['#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6', '#f97316'][index % 5]
                }
            }))
        }]
    });

    const linksCityChart = echarts.init(document.getElementById('publicLinksCityTop'));
    tickColor(linksCityChart);
    linksCityChart.setOption({
        tooltip: { trigger: 'item' },
        series: [{
            type: 'pie',
            radius: ['0%', '70%'],
            avoidLabelOverlap: true,
            itemStyle: { borderColor: '#121a16', borderWidth: 2 },
            label: { show: true, fontSize: valueLabelSize('pie'), color: '#d6e6dc', fontWeight: 700, formatter: '{b}\n{c}' },
            data: data.cidades_links_top5.labels.map((label, index) => ({
                name: label,
                value: data.cidades_links_top5.valores[index],
                itemStyle: {
                    color: ['#22c55e', '#3b82f6', '#eab308', '#ec4899', '#06b6d4'][index % 5]
                }
            }))
        }]
    });

    window.addEventListener('resize', () => {
        clicksChart.resize();
        linksChart.resize();
        clicksCityChart.resize();
        linksCityChart.resize();
    });
}
if (window.echarts) { loadPublicCharts(); } else { window.addEventListener('load', loadPublicCharts); }

function animateCount(el, prefix, end) {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) { el.textContent = prefix + end; return; }
    const duration = 700;
    const start = performance.now();
    function tick(now) {
        const t = Math.min((now - start) / duration, 1);
        const value = Math.round(end * (1 - Math.pow(1 - t, 3)));
        el.textContent = prefix + value;
        if (t < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
}

function initResultModal() {
    const overlay = document.getElementById('result-modal-overlay');
    if (!overlay) return;

    const closeButton = document.getElementById('result-modal-close');
    const closeModal = function () {
        overlay.remove();
        document.body.style.overflow = '';
    };

    document.body.style.overflow = 'hidden';

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) {
            closeModal();
        }
    });

    const copyButton = document.getElementById('copy-short-link');
    if (copyButton) {
        copyButton.addEventListener('click', async function () {
            const text = copyButton.getAttribute('data-copy-text') || '';
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                copyButton.textContent = 'Copiado!';
                setTimeout(function () { copyButton.textContent = 'Copiar'; }, 1200);
            } catch (error) {
                copyButton.textContent = 'Falhou';
                setTimeout(function () { copyButton.textContent = 'Copiar'; }, 1200);
            }
        });
    }
}

initResultModal();
</script>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>
