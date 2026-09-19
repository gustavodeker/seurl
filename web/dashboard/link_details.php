<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
$usuario = current_user();

$slug = trim(query('slug', ''));
$periodo = query('periodo', '');
$historySearch = trim(query('history_search', ''));
$page = max(1, (int) query('clicks_page', '1'));
$perPage = 20;

if ($slug === '') {
    flash('error', 'Link inválido.');
    redirect_to('acompanhamento', ['links_view' => 'links_rastreaveis']);
}

$link = user_link($usuario['id'], $slug);
if (!$link || (int) ($link['ativo'] ?? 0) !== 1 || (int) ($link['tracking_ativo'] ?? 0) !== 1) {
    flash('error', 'Link rastreável não encontrado.');
    redirect_to('acompanhamento', ['links_view' => 'links_rastreaveis']);
}

$periodClause = build_click_period_clause($periodo);
$totalClicks = count_link_clicks($usuario, $slug, $periodo);
$overview = fetch_one(
    'SELECT
        COUNT(*) AS total_clicks,
        COUNT(DISTINCT c.ip) AS unique_clicks,
        MAX(c.click_at) AS last_click_at
     FROM clicks c
     INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
     WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause,
    [$usuario['id'], $slug]
);
$uniqueClicks = (int) ($overview['unique_clicks'] ?? 0);
$lastClickAt = $overview['last_click_at'] ?? null;

$dailyClicks = fetch_all(
    'SELECT DATE(c.click_at) AS dia, COUNT(*) AS total
     FROM clicks c
     INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
     WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . '
     GROUP BY DATE(c.click_at)
     ORDER BY dia ASC',
    [$usuario['id'], $slug]
);

$countryStats = fetch_all(
    'SELECT COALESCE(NULLIF(TRIM(c.pais), ""), "Desconhecido") AS pais, COUNT(*) AS total
     FROM clicks c
     INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
     WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . '
     GROUP BY COALESCE(NULLIF(TRIM(c.pais), ""), "Desconhecido")
     ORDER BY total DESC
     LIMIT 5',
    [$usuario['id'], $slug]
);

$referrerStats = fetch_all(
    'SELECT COALESCE(NULLIF(TRIM(c.referer), ""), "Direto/Desconhecido") AS referer, COUNT(*) AS total
     FROM clicks c
     INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
     WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . '
     GROUP BY COALESCE(NULLIF(TRIM(c.referer), ""), "Direto/Desconhecido")
     ORDER BY total DESC
     LIMIT 5',
    [$usuario['id'], $slug]
);

$deviceStats = fetch_all(
    'SELECT COALESCE(NULLIF(TRIM(c.dispositivo), ""), "Desconhecido") AS dispositivo, COUNT(*) AS total
     FROM clicks c
     INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
     WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . '
     GROUP BY COALESCE(NULLIF(TRIM(c.dispositivo), ""), "Desconhecido")
     ORDER BY total DESC
     LIMIT 5',
    [$usuario['id'], $slug]
);

$historyTotal = count_link_clicks($usuario, $slug, '', $historySearch);
$totalPages = max(1, (int) ceil($historyTotal / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;
$clicks = list_link_clicks($usuario, $slug, '', $perPage, $offset, $historySearch);

$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do link</title>
    <script src="https://cdn.jsdelivr.net/npm/echarts@5/dist/echarts.min.js"></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main acompanhamento-main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel links-panel bitly-like-panel details-panel">
            <div class="actions" style="margin-bottom: 12px;">
                <a class="button secondary" href="index.php?page=acompanhamento&links_view=links_rastreaveis">Voltar à lista</a>
            </div>

            <div class="detail-hero-row">
                <div class="detail-top-card">
                    <div class="detail-main detail-main-split">
                        <div class="detail-inner-box detail-main-info">
                            <h2><?= e($link['url']) ?></h2>
                            <a class="detail-short" href="<?= e(build_short_url($link['url'])) ?>" target="_blank"><?= e(build_short_url($link['url'])) ?></a>
                            <p class="detail-destination"><?= e($link['urldestino']) ?></p>
                            <p class="muted">Senha: <?= !empty($link['senha_hash']) ? 'Sim' : 'Não' ?></p>
                            <p class="muted">Expira em: <?= !empty($link['expira_em']) ? e(date('d/m/Y H:i', strtotime($link['expira_em']))) : 'Não expira' ?></p>
                            <p class="muted">Criado em <?= !empty($link['created_at']) ? e(date('d/m/Y H:i', strtotime($link['created_at']))) : '-' ?></p>
                        </div>
                        <div class="detail-inner-box detail-inline-qr">
                                <div class="detail-inline-qr-title">QR Code</div>
                                <?php if (!empty($link['qr_code_url'])): ?>
                                    <img src="<?= e($link['qr_code_url']) ?>" alt="QR Code" width="132" height="132">
                                    <button
                                        type="button"
                                        class="result-mini-btn js-view-qr"
                                        data-qr-url="<?= e($link['qr_code_url']) ?>"
                                        data-short-url="<?= e(build_short_url($link['url'])) ?>"
                                        data-slug="<?= e($link['url']) ?>"
                                    >Ver QR Code</button>
                                <?php else: ?>
                                    <div class="qr-placeholder">Sem QR</div>
                                <?php endif; ?>
                        </div>
                        <div class="detail-top-actions">
                            <button type="button" class="button danger-btn detail-delete-inline-btn" id="open-delete-link-modal">Excluir link</button>
                        </div>
                    </div>
                </div>
                <div class="trackable-kpis detail-kpis-side">
                    <div class="kpi-card"><span class="kpi-label">Cliques</span><strong class="kpi-value"><?= number_format((int) $totalClicks, 0, ',', '.') ?></strong></div>
                    <div class="kpi-card"><span class="kpi-label">Únicos (IP)</span><strong class="kpi-value"><?= number_format((int) $uniqueClicks, 0, ',', '.') ?></strong></div>
                    <div class="kpi-card"><span class="kpi-label">Último clique</span><strong class="kpi-value"><?= $lastClickAt ? e(date('d/m/Y H:i', strtotime($lastClickAt))) : '-' ?></strong></div>
                    <div class="kpi-card"><span class="kpi-label">Período</span><strong class="kpi-value"><?= $periodo === '7d' ? '7 dias' : ($periodo === '30d' ? '30 dias' : ($periodo === '90d' ? '90 dias' : 'Todos')) ?></strong></div>
                </div>
            </div>

            <section class="history-panel">
                <h3 style="margin-top: 0;">Gráficos</h3>
                <form method="get" class="links-filter-row detail-compact-filter" style="margin-bottom: 10px;">
                    <input type="hidden" name="page" value="acompanhamento-detalhes">
                    <input type="hidden" name="slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="clicks_page" value="1">
                    <select name="periodo" class="compact-control" aria-label="Período">
                        <option value="">Período: todos</option>
                        <option value="7d" <?= $periodo === '7d' ? 'selected' : '' ?>>Últimos 7 dias</option>
                        <option value="30d" <?= $periodo === '30d' ? 'selected' : '' ?>>Últimos 30 dias</option>
                        <option value="90d" <?= $periodo === '90d' ? 'selected' : '' ?>>Últimos 90 dias</option>
                    </select>
                    <button type="submit" class="compact-control">Filtrar</button>
                    <a class="button secondary compact-control compact-link-btn" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&clicks_page=1">Limpar</a>
                    <a class="button secondary compact-control compact-link-btn" href="index.php?page=export_csv&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>">Exportar CSV</a>
                </form>

                <div class="detail-grid-2">
                    <div class="mini-panel">
                        <h3>Engajamento ao longo do tempo</h3>
                        <div class="chart-wrap"><div id="engagementChart" class="echarts-box"></div></div>
                    </div>
                    <div class="mini-panel">
                        <h3>Localizações</h3>
                        <div class="chart-wrap"><div id="locationsChart" class="echarts-box"></div></div>
                    </div>
                </div>

                <div class="detail-grid-2">
                    <div class="mini-panel">
                        <h3>Referrers</h3>
                        <div class="chart-wrap chart-wrap-with-legend" id="referrersWrap">
                            <div class="chart-canvas-box"><div id="referrersChart" class="echarts-box"></div></div>
                            <div class="chart-custom-legend" id="referrersLegend"></div>
                        </div>
                    </div>
                    <div class="mini-panel">
                        <h3>Dispositivos</h3>
                        <div class="chart-wrap chart-wrap-with-legend" id="devicesWrap">
                            <div class="chart-canvas-box"><div id="devicesChart" class="echarts-box"></div></div>
                            <div class="chart-custom-legend" id="devicesLegend"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="history-panel">
                <h3 style="margin-top: 0;">Histórico de cliques</h3>
                <form method="get" class="links-filter-row detail-compact-filter" style="margin-bottom: 8px;">
                    <input type="hidden" name="page" value="acompanhamento-detalhes">
                    <input type="hidden" name="slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="periodo" value="<?= e($periodo) ?>">
                    <input type="hidden" name="clicks_page" value="1">
                    <input
                        type="text"
                        name="history_search"
                        class="compact-control"
                        aria-label="Pesquisar no histórico"
                        placeholder="Pesquisar em qualquer campo da tabela"
                        value="<?= e($historySearch) ?>"
                    >
                    <button type="submit" class="compact-control">Buscar</button>
                    <a class="button secondary compact-control compact-link-btn" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>&clicks_page=1">Limpar</a>
                </form>
                <div class="table-wrap">
                    <table class="links-table details-clicks-table">
                    <thead>
                        <tr>
                            <th>Data/Hora</th>
                            <th>IP</th>
                            <th>País</th>
                            <th>Estado</th>
                            <th>Cidade</th>
                            <th>Sistema</th>
                            <th>Dispositivo</th>
                            <th>Navegador</th>
                            <th>Referer</th>
                            <th>User Agent</th>
                            <th>UTM Source</th>
                            <th>Origem App</th>
                            <th>Categoria ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$clicks): ?>
                            <tr><td colspan="13">Nenhum clique no período selecionado.</td></tr>
                        <?php else: ?>
                            <?php foreach ($clicks as $click): ?>
                                <tr>
                                    <td><?= !empty($click['click_at']) ? e(date('d/m/Y H:i:s', strtotime($click['click_at']))) : '-' ?></td>
                                    <td><?= e((string) ($click['ip'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['pais'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['estado'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['cidade'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['so'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['dispositivo'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['navegador'] ?? '-')) ?></td>
                                    <td title="<?= e((string) ($click['referer'] ?? '-')) ?>"><?= e((string) ($click['referer'] ?? '-')) ?></td>
                                    <td title="<?= e((string) ($click['user_agent'] ?? '-')) ?>"><?= e((string) ($click['user_agent'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['utm_source'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['origem_app'] ?? '-')) ?></td>
                                    <td><?= e((string) ($click['categoria_id'] ?? '-')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    </table>
                </div>

                <div class="actions" style="margin-top: 12px; align-items: center;">
                    <?php if ($page > 1): ?>
                        <a class="button secondary" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>&history_search=<?= urlencode($historySearch) ?>&clicks_page=<?= (int) ($page - 1) ?>">Anterior</a>
                    <?php endif; ?>
                    <span class="muted">Página <?= (int) $page ?> de <?= (int) $totalPages ?> (<?= number_format((int) $historyTotal, 0, ',', '.') ?> registros)</span>
                    <?php if ($page < $totalPages): ?>
                        <a class="button secondary" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>&history_search=<?= urlencode($historySearch) ?>&clicks_page=<?= (int) ($page + 1) ?>">Próxima</a>
                    <?php endif; ?>
                </div>
            </section>

            <form method="post" action="index.php?page=acompanhamento" id="delete-link-form-details" class="hidden-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete_link">
                <input type="hidden" name="links_view" value="links_rastreaveis">
                <input type="hidden" name="slug_delete" value="<?= e($link['url']) ?>">
            </form>

            <div id="delete-modal-details" class="modal-backdrop" hidden>
                <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="delete-title-details">
                    <div class="modal-header">
                        <h3 id="delete-title-details">Confirmar exclusão</h3>
                        <button type="button" class="modal-close js-close-modal-details" aria-label="Fechar">&times;</button>
                    </div>
                    <p>Deseja realmente excluir este link?</p>
                    <div class="modal-actions">
                        <button type="button" class="button secondary js-close-modal-details">Cancelar</button>
                        <button type="button" class="button danger-btn" id="confirm-delete-link-details">Excluir</button>
                    </div>
                </div>
            </div>

            <div id="qr-modal-details" class="result-modal-overlay" hidden>
                <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="qr-modal-title-details">
                    <button type="button" class="result-modal-close js-close-qr-modal-details" aria-label="Fechar">&times;</button>
                    <h3 id="qr-modal-title-details">QR Code</h3>
                    <div class="result-link-actions">
                        <a class="code" id="qr-modal-slug-details" href="#" target="_blank" rel="noopener"></a>
                        <button type="button" class="result-mini-btn" id="copy-qr-slug-details">Copiar</button>
                    </div>
                    <div class="result-qr">
                        <img id="qr-modal-image-details" src="" alt="QR Code do link curto" loading="lazy" width="220" height="220">
                        <button type="button" class="result-mini-btn" id="download-qr-modal-details" data-download-url="" data-filename="">Download QR Code</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<script>
    (function () {
        var openButton = document.getElementById('open-delete-link-modal');
        var modal = document.getElementById('delete-modal-details');
        var confirmButton = document.getElementById('confirm-delete-link-details');
        var form = document.getElementById('delete-link-form-details');
        if (!openButton || !modal || !confirmButton || !form) return;

        function openModal() { modal.hidden = false; }
        function closeModal() { modal.hidden = true; }

        openButton.addEventListener('click', openModal);
        modal.querySelectorAll('.js-close-modal-details').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal();
        });
        confirmButton.addEventListener('click', function () {
            form.submit();
        });
    })();

    (function () {
        var qrModal = document.getElementById('qr-modal-details');
        var qrSlug = document.getElementById('qr-modal-slug-details');
        var qrImage = document.getElementById('qr-modal-image-details');
        var copyButton = document.getElementById('copy-qr-slug-details');
        var downloadButton = document.getElementById('download-qr-modal-details');
        if (!qrModal || !qrSlug || !qrImage || !copyButton || !downloadButton) return;

        function openModal() { qrModal.hidden = false; }
        function closeModal() { qrModal.hidden = true; }

        document.querySelectorAll('.js-view-qr').forEach(function (button) {
            button.addEventListener('click', function () {
                var qrUrl = button.dataset.qrUrl || '';
                var shortUrl = button.dataset.shortUrl || '';
                var slug = button.dataset.slug || 'qrcode';
                if (!qrUrl || !shortUrl) return;
                qrSlug.href = shortUrl;
                qrSlug.textContent = shortUrl;
                qrImage.src = qrUrl;
                downloadButton.dataset.downloadUrl = qrUrl;
                downloadButton.dataset.filename = 'qrcode-' + slug + '.png';
                openModal();
            });
        });

        qrModal.querySelectorAll('.js-close-qr-modal-details').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });
        qrModal.addEventListener('click', function (event) {
            if (event.target === qrModal) closeModal();
        });

        copyButton.addEventListener('click', async function () {
            var text = qrSlug.textContent || '';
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

        downloadButton.addEventListener('click', async function () {
            var url = downloadButton.dataset.downloadUrl || '';
            var filename = downloadButton.dataset.filename || 'qrcode.png';
            if (!url) return;
            try {
                var response = await fetch(url, { mode: 'cors' });
                if (!response.ok) throw new Error('download_error');
                var blob = await response.blob();
                var blobUrl = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = blobUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(blobUrl);
            } catch (error) {
                window.open(url, '_blank', 'noopener');
            }
        });
    })();

    (function () {
        var charts = [];
        var chartData = {
            engagement: {
                labels: <?= json_encode(array_map(function ($row) { return date('d/m', strtotime((string) ($row['dia'] ?? 'now'))); }, $dailyClicks)) ?>,
                values: <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $dailyClicks)) ?>
            },
            locations: {
                labels: <?= json_encode(array_map(function ($row) { return (string) ($row['pais'] ?? 'Desconhecido'); }, $countryStats)) ?>,
                values: <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $countryStats)) ?>
            },
            referrers: {
                labels: <?= json_encode(array_map(function ($row) { return (string) ($row['referer'] ?? 'Direto/Desconhecido'); }, $referrerStats)) ?>,
                values: <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $referrerStats)) ?>
            },
            devices: {
                labels: <?= json_encode(array_map(function ($row) { return (string) ($row['dispositivo'] ?? 'Desconhecido'); }, $deviceStats)) ?>,
                values: <?= json_encode(array_map(function ($row) { return (int) ($row['total'] ?? 0); }, $deviceStats)) ?>
            }
        };

        var palette = ['#2fdd9a', '#3b82f6', '#fb7185', '#fbbf24', '#a78bfa', '#14b8a6'];

        function truncateLegendLabel(text) {
            if (!text) return '';
            return text.length > 30 ? text.slice(0, 30) + '...' : text;
        }

        function renderCustomLegend(legendId, labels, values, colors) {
            var legend = document.getElementById(legendId);
            if (!legend) return;
            legend.innerHTML = '';
            labels.forEach(function (label, index) {
                var item = document.createElement('div');
                item.className = 'legend-item';
                var dot = document.createElement('span');
                dot.className = 'legend-dot';
                dot.style.background = colors[index % colors.length];
                var text = document.createElement('span');
                text.className = 'legend-text';
                text.textContent = truncateLegendLabel(String(label)) + ' (' + String(values[index] || 0) + ')';
                item.appendChild(dot);
                item.appendChild(text);
                legend.appendChild(item);
            });
        }

        function updateLegendStacking() {
            ['referrersWrap', 'devicesWrap'].forEach(function (id) {
                var wrap = document.getElementById(id);
                if (!wrap) return;
                if (wrap.clientWidth < 520) wrap.classList.add('is-stacked');
                else wrap.classList.remove('is-stacked');
            });
        }

        function renderBarChart(id, labels, values, horizontal) {
            var element = document.getElementById(id);
            if (!element || !labels.length) return;
            var chart = echarts.init(element);
            chart.setOption({
                tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' }, backgroundColor: '#121a16', borderColor: '#25312b', textStyle: { color: '#e8efe9' } },
                grid: { left: horizontal ? 70 : 40, right: 16, top: 16, bottom: horizontal ? 16 : 28 },
                xAxis: horizontal ? { type: 'value', minInterval: 1, axisLabel: { fontSize: 11, color: '#a9bcb0' } } : { type: 'category', data: labels, axisLabel: { fontSize: 11, color: '#a9bcb0' } },
                yAxis: horizontal ? { type: 'category', data: labels, axisLabel: { fontSize: 11, color: '#a9bcb0' } } : { type: 'value', minInterval: 1, axisLabel: { fontSize: 11, color: '#a9bcb0' }, splitLine: { lineStyle: { color: '#22302a' } } },
                series: [{
                    type: 'bar',
                    data: values,
                    barMaxWidth: 28,
                    itemStyle: { color: horizontal ? '#38bdf8' : '#2dd4bf', borderRadius: 6 }
                }]
            });
            charts.push(chart);
        }

        function renderDonutChart(id, labels, values, asPie, legendId) {
            var element = document.getElementById(id);
            if (!element || !labels.length) return;
            var colors = labels.map(function (_, i) { return palette[i % palette.length]; });
            var chart = echarts.init(element);
            chart.setOption({
                tooltip: { trigger: 'item', backgroundColor: '#121a16', borderColor: '#25312b', textStyle: { color: '#e8efe9' } },
                series: [{
                    type: 'pie',
                    radius: asPie ? '70%' : ['45%', '70%'],
                    itemStyle: { borderColor: '#121a16', borderWidth: 2 },
                    label: { show: false },
                    labelLine: { show: false },
                    data: labels.map(function (label, i) {
                        return { name: label, value: values[i] || 0, itemStyle: { color: colors[i] } };
                    })
                }]
            });
            renderCustomLegend(legendId, labels, values, colors);
            charts.push(chart);
        }

        renderBarChart('engagementChart', chartData.engagement.labels, chartData.engagement.values, false);
        renderBarChart('locationsChart', chartData.locations.labels, chartData.locations.values, true);
        renderDonutChart('referrersChart', chartData.referrers.labels, chartData.referrers.values, true, 'referrersLegend');
        renderDonutChart('devicesChart', chartData.devices.labels, chartData.devices.values, false, 'devicesLegend');
        updateLegendStacking();

        var resizeTimer = null;
        window.addEventListener('resize', function () {
            if (resizeTimer) clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                updateLegendStacking();
                charts.forEach(function (chart) {
                    if (chart) chart.resize();
                });
            }, 80);
        });
    })();
</script>
</body>
</html>
