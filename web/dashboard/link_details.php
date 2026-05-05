<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
$usuario = current_user();

$slug = trim(query('slug', ''));
$periodo = query('periodo', '');
$page = max(1, (int) query('clicks_page', '1'));
$perPage = 50;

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
$dailyMax = 0;
foreach ($dailyClicks as $item) {
    $dailyMax = max($dailyMax, (int) ($item['total'] ?? 0));
}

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

if (!function_exists('build_donut_gradient')) {
    function build_donut_gradient($rows)
    {
        $colors = ['#12b5c9', '#2b59d9', '#f58a0a', '#8f98ab', '#ccd4e4'];
        $total = 0;
        foreach ($rows as $row) {
            $total += (int) ($row['total'] ?? 0);
        }
        if ($total <= 0) {
            return 'conic-gradient(#e3e9f5 0deg 360deg)';
        }
        $start = 0.0;
        $segments = [];
        foreach ($rows as $index => $row) {
            $value = (int) ($row['total'] ?? 0);
            $deg = ($value / $total) * 360.0;
            $end = $start + $deg;
            $color = $colors[$index % count($colors)];
            $segments[] = $color . ' ' . number_format($start, 2, '.', '') . 'deg ' . number_format($end, 2, '.', '') . 'deg';
            $start = $end;
        }
        return 'conic-gradient(' . implode(', ', $segments) . ')';
    }
}

$referrerDonut = build_donut_gradient($referrerStats);
$deviceDonut = build_donut_gradient($deviceStats);

$totalPages = max(1, (int) ceil($totalClicks / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;
$clicks = list_link_clicks($usuario, $slug, $periodo, $perPage, $offset);

$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do link</title>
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
                    <div class="detail-main">
                        <h2><?= e($link['url']) ?></h2>
                        <a class="detail-short" href="<?= e(build_short_url($link['url'])) ?>" target="_blank"><?= e(build_short_url($link['url'])) ?></a>
                        <p class="detail-destination"><?= e($link['urldestino']) ?></p>
                        <p class="muted">Senha: <?= !empty($link['senha_hash']) ? 'Sim' : 'Não' ?></p>
                        <p class="muted">Expira em: <?= !empty($link['expira_em']) ? e(date('d/m/Y H:i', strtotime($link['expira_em']))) : 'Não expira' ?></p>
                        <p class="muted">Criado em <?= !empty($link['created_at']) ? e(date('d/m/Y H:i', strtotime($link['created_at']))) : '-' ?></p>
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

            <div class="detail-dual-cards">
                <div class="mini-panel">
                    <h3>QR Code</h3>
                    <div class="qr-row">
                        <?php if (!empty($link['qr_code_url'])): ?>
                            <img src="<?= e($link['qr_code_url']) ?>" alt="QR Code" width="96" height="96">
                        <?php else: ?>
                            <div class="qr-placeholder">QR</div>
                        <?php endif; ?>
                        <?php if (!empty($link['qr_code_url'])): ?>
                            <a class="result-mini-btn" href="<?= e($link['qr_code_url']) ?>" target="_blank" rel="noopener">Ver QR</a>
                        <?php else: ?>
                            <button type="button" class="result-mini-btn" disabled>Sem QR</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mini-panel">
                    <h3>Página do link</h3>
                    <div class="qr-row">
                        <div class="qr-placeholder">LP</div>
                        <button type="button" class="result-mini-btn" disabled>Em breve</button>
                    </div>
                </div>
            </div>

            <form method="get" class="links-filter-row" style="margin-bottom: 10px;">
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
            </form>

            <div class="detail-grid-2">
                <div class="mini-panel">
                    <h3>Engajamento ao longo do tempo</h3>
                    <div class="engagement-bars">
                        <?php if (!$dailyClicks): ?>
                            <p class="muted">Sem dados para o período.</p>
                        <?php else: ?>
                            <?php foreach ($dailyClicks as $item): ?>
                                <?php
                                $value = (int) ($item['total'] ?? 0);
                                $height = $dailyMax > 0 ? max(8, (int) round(($value / $dailyMax) * 120)) : 8;
                                ?>
                                <div class="bar-col" title="<?= e(date('d/m', strtotime((string) $item['dia']))) ?>: <?= e((string) $value) ?>">
                                    <span class="bar" style="height: <?= (int) $height ?>px;"></span>
                                    <small><?= e(date('d/m', strtotime((string) $item['dia']))) ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mini-panel">
                    <h3>Localizações</h3>
                    <div class="location-list">
                        <?php if (!$countryStats): ?>
                            <p class="muted">Sem dados de localização.</p>
                        <?php else: ?>
                            <?php foreach ($countryStats as $row): ?>
                                <?php
                                $value = (int) ($row['total'] ?? 0);
                                $pct = $totalClicks > 0 ? ($value / $totalClicks) * 100 : 0;
                                ?>
                                <div class="location-row">
                                    <span class="location-name"><?= e((string) $row['pais']) ?></span>
                                    <span class="location-track"><span style="width: <?= e(number_format($pct, 2, '.', '')) ?>%"></span></span>
                                    <span class="location-value"><?= number_format($value, 0, ',', '.') ?> (<?= number_format($pct, 1, ',', '.') ?>%)</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="detail-grid-2">
                <div class="mini-panel">
                    <h3>Referrers</h3>
                    <div class="donut-wrap">
                        <div class="donut" style="background: <?= e($referrerDonut) ?>;"></div>
                        <div class="donut-legend">
                            <?php foreach ($referrerStats as $row): ?>
                                <div><span><?= e((string) $row['referer']) ?></span><strong><?= number_format((int) ($row['total'] ?? 0), 0, ',', '.') ?></strong></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="mini-panel">
                    <h3>Dispositivos</h3>
                    <div class="donut-wrap">
                        <div class="donut" style="background: <?= e($deviceDonut) ?>;"></div>
                        <div class="donut-legend">
                            <?php foreach ($deviceStats as $row): ?>
                                <div><span><?= e((string) $row['dispositivo']) ?></span><strong><?= number_format((int) ($row['total'] ?? 0), 0, ',', '.') ?></strong></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <h3 style="margin-top: 4px;">Histórico de cliques</h3>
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
                    <a class="button secondary" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>&clicks_page=<?= (int) ($page - 1) ?>">Anterior</a>
                <?php endif; ?>
                <span class="muted">Página <?= (int) $page ?> de <?= (int) $totalPages ?> (<?= number_format((int) $totalClicks, 0, ',', '.') ?> cliques)</span>
                <?php if ($page < $totalPages): ?>
                    <a class="button secondary" href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($slug) ?>&periodo=<?= urlencode($periodo) ?>&clicks_page=<?= (int) ($page + 1) ?>">Próxima</a>
                <?php endif; ?>
            </div>

            <form method="post" action="index.php?page=acompanhamento" id="delete-link-form-details" class="hidden-form">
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
</script>
</body>
</html>
