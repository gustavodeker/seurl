<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
$usuario = current_user();

if (is_post()) {
    $action = input('action', '');
    $linksViewPost = input('links_view', 'links_ativos');
    if (!in_array($linksViewPost, ['links_ativos', 'links_rastreaveis'], true)) {
        $linksViewPost = 'links_ativos';
    }

    if ($action === 'create_category') {
        $error = create_category($usuario, input('nome_categoria', ''));
        flash($error ? 'error' : 'success', $error ?: 'Categoria criada.');
        redirect_to('acompanhamento', ['links_view' => $linksViewPost]);
    }

    if ($action === 'edit_link') {
        $error = update_link_destination($usuario, input('slug_alvo', ''), input('novo_destino', ''));
        flash($error ? 'error' : 'success', $error ?: 'Destino atualizado.');
        redirect_to('acompanhamento', ['links_view' => $linksViewPost]);
    }

    if ($action === 'update_category') {
        $error = update_link_category($usuario, input('slug_categoria', ''), input('nova_categoria_id', ''), input('nova_categoria_nome', ''));
        flash($error ? 'error' : 'success', $error ?: 'Categoria atualizada.');
        redirect_to('acompanhamento', ['links_view' => $linksViewPost]);
    }

    if ($action === 'delete_link') {
        $error = delete_link($usuario, input('slug_delete', ''));
        flash($error ? 'error' : 'success', $error ?: 'Link excluído.');
        redirect_to('acompanhamento', ['links_view' => $linksViewPost]);
    }
}

$linksView = query('links_view', 'links_ativos');
if (!in_array($linksView, ['links_ativos', 'links_rastreaveis'], true)) {
    $linksView = 'links_ativos';
}

$activeFilters = [
    'categoria_id' => query('categoria_id', ''),
    'search' => trim(query('search', '')),
    'tracking_tipo' => 'nao_rastreavel',
];
$trackableFilters = [
    'categoria_id' => query('categoria_id', ''),
    'search' => trim(query('search', '')),
    'tracking_tipo' => 'rastreavel',
];
$graphFilters = [
    'periodo' => query('periodo', ''),
    'categoria_id' => query('categoria_id', ''),
    'app' => query('app', ''),
    'pais' => query('pais', ''),
    'slug' => trim(query('slug', '')),
];
$messages = consume_flash();
$categorias = list_user_categories($usuario['id']);
$plan = current_plan($usuario);
$summary = dashboard_summary($usuario, $graphFilters);
$graphApps = fetch_all(
    'SELECT origem_app FROM clicks WHERE usuario_id = ? AND origem_app IS NOT NULL AND origem_app <> "" GROUP BY origem_app ORDER BY origem_app ASC',
    [$usuario['id']]
);
$graphCountries = fetch_all(
    'SELECT pais FROM clicks WHERE usuario_id = ? AND pais IS NOT NULL AND pais <> "" GROUP BY pais ORDER BY pais ASC',
    [$usuario['id']]
);
$exportParams = [
    'periodo' => $graphFilters['periodo'],
    'categoria_id' => $graphFilters['categoria_id'] !== '' ? $graphFilters['categoria_id'] : $trackableFilters['categoria_id'],
    'app' => $graphFilters['app'],
    'pais' => $graphFilters['pais'],
    'slug' => $graphFilters['slug'],
];
$exportQuery = http_build_query(array_filter($exportParams, function ($value) {
    return $value !== '' && $value !== null;
}));
$exportHref = 'index.php?page=export_csv' . ($exportQuery !== '' ? '&' . $exportQuery : '');
$linksPerPage = 10;
$linksPage = 1;
$linksTotal = 0;
$linksTotalPages = 1;
$links = [];
$linksQueryBase = [
    'page' => 'acompanhamento',
    'links_view' => 'links_ativos',
    'categoria_id' => $activeFilters['categoria_id'],
    'tracking_tipo' => $activeFilters['tracking_tipo'],
    'search' => $activeFilters['search'],
];
if ($linksView === 'links_ativos') {
    $linksPage = max(1, (int) query('links_page', '1'));
    $linksTotal = count_user_links($usuario, $activeFilters);
    $linksTotalPages = max(1, (int) ceil($linksTotal / $linksPerPage));
    if ($linksPage > $linksTotalPages) {
        $linksPage = $linksTotalPages;
    }
    $linksOffset = ($linksPage - 1) * $linksPerPage;
    $links = list_user_links($usuario, $activeFilters, $linksPerPage, $linksOffset);
}

$trackablePerPage = 10;
$trackablePage = 1;
$trackableTotal = 0;
$trackableTotalPages = 1;
$trackableLinks = [];
$trackableSummary = [
    'total_clicks' => 0,
    'unique_clicks' => 0,
    'clicks_7d' => 0,
];
$trackableQueryBase = [
    'page' => 'acompanhamento',
    'links_view' => 'links_rastreaveis',
    'categoria_id' => $trackableFilters['categoria_id'],
    'search' => $trackableFilters['search'],
];
if ($linksView === 'links_rastreaveis') {
    $trackablePage = max(1, (int) query('rastreaveis_page', '1'));
    $trackableTotal = count_user_trackable_links($usuario, $trackableFilters);
    $trackableTotalPages = max(1, (int) ceil($trackableTotal / $trackablePerPage));
    if ($trackablePage > $trackableTotalPages) {
        $trackablePage = $trackableTotalPages;
    }
    $trackableOffset = ($trackablePage - 1) * $trackablePerPage;
    $trackableLinks = list_user_trackable_links_stats($usuario, $trackableFilters, $trackablePerPage, $trackableOffset);
    $trackableSummaryRow = fetch_one(
        'SELECT
            COUNT(c.id) AS total_clicks,
            COUNT(DISTINCT c.ip) AS unique_clicks,
            COALESCE(SUM(CASE WHEN c.click_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END), 0) AS clicks_7d
         FROM urls u
         LEFT JOIN clicks c ON c.url = u.url AND c.usuario_id = u.usuario_id
         WHERE u.usuario_id = ? AND u.ativo = 1 AND u.tracking_ativo = 1',
        [$usuario['id']]
    );
    if ($trackableSummaryRow) {
        $trackableSummary = [
            'total_clicks' => (int) ($trackableSummaryRow['total_clicks'] ?? 0),
            'unique_clicks' => (int) ($trackableSummaryRow['unique_clicks'] ?? 0),
            'clicks_7d' => (int) ($trackableSummaryRow['clicks_7d'] ?? 0),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acompanhamento</title>
    <script src="https://cdn.jsdelivr.net/npm/echarts@5/dist/echarts.min.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,500,0,0">
</head>
<body><?php include __DIR__ . '/../header.php'; ?>
<main class="main acompanhamento-main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel links-submenu-panel">
            <nav class="links-submenu" aria-label="Submenu de acompanhamento">
                <a class="submenu-link <?= $linksView === 'links_ativos' ? 'active' : '' ?>" href="index.php?page=acompanhamento&links_view=links_ativos">Links Simples</a>
                <a class="submenu-link <?= $linksView === 'links_rastreaveis' ? 'active' : '' ?>" href="index.php?page=acompanhamento&links_view=links_rastreaveis">Links rastreáveis</a>
            </nav>
        </section>

        <?php if ($linksView === 'links_ativos'): ?>
        <section class="panel links-panel">
            <h2>Links simples (<?= (int) $linksTotal ?>)</h2>
            <form method="get" class="links-filter-row" style="margin-bottom: 10px;">
                <input type="hidden" name="page" value="acompanhamento">
                <input type="hidden" name="links_view" value="links_ativos">
                <input type="hidden" name="links_page" value="1">
                <select name="categoria_id" class="compact-control" aria-label="Categoria">
                    <option value="">Categoria: todas</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= e($categoria['id']) ?>" <?= $activeFilters['categoria_id'] === $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input
                    type="text"
                    name="search"
                    class="compact-control"
                    aria-label="Pesquisar slug ou destino"
                    placeholder="Pesquisar slug ou destino"
                    value="<?= e($activeFilters['search']) ?>"
                >
                <button type="submit" class="compact-control">Filtrar</button>
                <a class="button secondary compact-control compact-link-btn" href="index.php?page=acompanhamento&links_view=links_ativos&links_page=1">Limpar</a>
            </form>
            <div class="table-wrap">
                <table class="links-table">
                    <thead>
                        <tr>
                            <th>Slug</th>
                            <th>Destino</th>
                            <th>Plano</th>
                            <th>Senha</th>
                            <th>Expira em</th>
                            <th>Categoria</th>
                            <th>Data/Hora</th>
                            <th>QR</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($links as $link): ?>
                            <tr>
                                <td><a class="code" href="<?= e(build_short_url($link['url'])) ?>" target="_blank" title="<?= e(build_short_url($link['url'])) ?>"><?= e($link['url']) ?></a></td>
                                <td class="destino-cell" title="<?= e($link['urldestino']) ?>">
                                    <button
                                        type="button"
                                        class="cell-link js-view-destino"
                                        data-destino="<?= e($link['urldestino']) ?>"
                                        aria-label="Ver destino completo"
                                    ><?= e($link['urldestino']) ?></button>
                                </td>
                                <td><?= (int) $link['tracking_ativo'] === 1 ? 'Rastreável' : 'Simples' ?></td>
                                <td><?= !empty($link['senha_hash']) ? 'Sim' : 'Não' ?></td>
                                <td><?= !empty($link['expira_em']) ? e(date('d/m/Y H:i', strtotime($link['expira_em']))) : 'Não expira' ?></td>
                                <td><?= e($link['categoria']) ?></td>
                                <td><?= !empty($link['created_at']) ? e(date('d/m/Y H:i', strtotime($link['created_at']))) : '-' ?></td>
                                <td>
                                    <?php if (!empty($link['qr_code_url'])): ?>
                                        <button
                                            type="button"
                                            class="result-mini-btn js-view-qr"
                                            data-qr-url="<?= e($link['qr_code_url']) ?>"
                                            data-short-url="<?= e(build_short_url($link['url'])) ?>"
                                            data-slug="<?= e($link['url']) ?>"
                                            aria-label="Ver QR Code"
                                        >QR</button>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="actions-cell">
                                    <div class="row-actions">
                                        <?php if (plan_can('edit_destination', $usuario)): ?>
                                            <button
                                                type="button"
                                                class="icon-btn js-edit-link"
                                                data-slug="<?= e($link['url']) ?>"
                                                data-destino="<?= e($link['urldestino']) ?>"
                                                aria-label="Editar destino"
                                                title="Editar destino"
                                            >&#9998;</button>
                                        <?php endif; ?>
                                        <?php if (plan_can('categories', $usuario)): ?>
                                            <button
                                                type="button"
                                                class="icon-btn js-category-link"
                                                data-slug="<?= e($link['url']) ?>"
                                                data-categoria-id="<?= e((string) ($link['categoria_id'] ?? '')) ?>"
                                                aria-label="Trocar categoria"
                                                title="Trocar categoria"
                                            >&#128278;</button>
                                        <?php endif; ?>
                                        <button
                                            type="button"
                                            class="icon-btn danger js-delete-link"
                                            data-slug="<?= e($link['url']) ?>"
                                            aria-label="Excluir link"
                                            title="Excluir link"
                                        ><span class="material-symbols-outlined icon-google icon-delete-google">delete</span></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (plan_can('edit_destination', $usuario)): ?>
                <form method="post" id="edit-link-form" class="hidden-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit_link">
                    <input type="hidden" name="links_view" value="links_ativos">
                    <input type="hidden" name="slug_alvo" value="">
                    <input type="hidden" name="novo_destino" value="">
                </form>
            <?php endif; ?>
            <?php if (plan_can('categories', $usuario)): ?>
                <form method="post" id="category-link-form" class="hidden-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_category">
                    <input type="hidden" name="links_view" value="links_ativos">
                    <input type="hidden" name="slug_categoria" value="">
                    <input type="hidden" name="nova_categoria_id" value="">
                    <input type="hidden" name="nova_categoria_nome" value="">
                </form>
            <?php endif; ?>
<form method="post" id="delete-link-form" class="hidden-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_link">
                <input type="hidden" name="links_view" value="links_ativos">
                <input type="hidden" name="slug_delete" value="">
            </form>
            <?php if (plan_can('edit_destination', $usuario)): ?>
                <div id="edit-destino-modal" class="modal-backdrop" hidden>
                    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="edit-destino-title">
                        <div class="modal-header">
                            <h3 id="edit-destino-title">Editar destino</h3>
                            <button type="button" class="modal-close js-close-modal" data-modal="edit-destino-modal" aria-label="Fechar">&times;</button>
                        </div>
                        <label for="edit-destino-input">Novo destino</label>
                        <input id="edit-destino-input" type="url" maxlength="2048" required>
                        <div class="modal-actions">
                            <button type="button" class="button secondary js-close-modal" data-modal="edit-destino-modal">Cancelar</button>
                            <button type="button" class="button js-save-edit-destino">Salvar</button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (plan_can('categories', $usuario)): ?>
                <div id="category-modal" class="modal-backdrop" hidden>
                    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="category-title">
                        <div class="modal-header">
                            <h3 id="category-title">Trocar categoria</h3>
                            <button type="button" class="modal-close js-close-modal" data-modal="category-modal" aria-label="Fechar">&times;</button>
                        </div>
                        <label for="category-select-input">Categoria</label>
                        <select id="category-select-input">
                            <option value="">Sem categoria</option>
                            <option value="__nova__">+ Nova categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= e($categoria['id']) ?>"><?= e($categoria['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div id="category-new-row" hidden>
                            <label for="category-new-input">Nova categoria</label>
                            <input id="category-new-input" type="text" maxlength="20" placeholder="Digite uma nova categoria">
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="button secondary js-close-modal" data-modal="category-modal">Cancelar</button>
                            <button type="button" class="button js-save-category">Salvar</button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div id="delete-modal" class="modal-backdrop" hidden>
                <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="delete-title">
                    <div class="modal-header">
                        <h3 id="delete-title">Confirmar exclusão</h3>
                        <button type="button" class="modal-close js-close-modal" data-modal="delete-modal" aria-label="Fechar">&times;</button>
                    </div>
                    <p>Deseja realmente excluir este link?</p>
                    <div class="modal-actions">
                        <button type="button" class="button secondary js-close-modal" data-modal="delete-modal">Cancelar</button>
                        <button type="button" class="button danger-btn js-confirm-delete">Excluir</button>
                    </div>
                </div>
            </div>
            <div id="destino-modal" class="result-modal-overlay" hidden>
                <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="destino-modal-title">
                    <button type="button" class="result-modal-close js-close-modal" data-modal="destino-modal" aria-label="Fechar">&times;</button>
                    <h3 id="destino-modal-title">URL destino</h3>
                    <div class="result-link-actions destino-actions">
                        <a class="code destino-full-link" id="destino-modal-link" href="#" target="_blank" rel="noopener"></a>
                        <button type="button" class="result-mini-btn" id="copy-destino-link">Copiar</button>
                    </div>
                </div>
            </div>
            <div id="qr-modal" class="result-modal-overlay" hidden>
                <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="qr-modal-title">
                    <button type="button" class="result-modal-close js-close-modal" data-modal="qr-modal" aria-label="Fechar">&times;</button>
                    <h3 id="qr-modal-title">QR Code</h3>
                    <div class="result-link-actions">
                        <a class="code" id="qr-modal-slug" href="#" target="_blank" rel="noopener"></a>
                        <button type="button" class="result-mini-btn" id="copy-qr-slug">Copiar</button>
                    </div>
                    <div class="result-qr">
                        <img id="qr-modal-image" src="" alt="QR Code do link curto" loading="lazy" width="220" height="220">
                        <button type="button" class="result-mini-btn" id="download-qr-modal" data-download-url="" data-filename="">Download QR Code</button>
                    </div>
                </div>
            </div>
            <div class="actions" style="margin-top: 12px; align-items: center;">
                <?php if ($linksPage > 1): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($linksQueryBase, ['links_page' => $linksPage - 1]))) ?>">Anterior</a>
                <?php endif; ?>
                <span class="muted">Página <?= (int) $linksPage ?> de <?= (int) $linksTotalPages ?> (<?= (int) $linksTotal ?> links)</span>
                <?php if ($linksPage < $linksTotalPages): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($linksQueryBase, ['links_page' => $linksPage + 1]))) ?>">Próxima</a>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($linksView === 'links_rastreaveis'): ?>
        <section class="panel links-panel bitly-like-panel">
            <h2>Links rastreáveis (<?= (int) $trackableTotal ?>)</h2>
            <div class="trackable-kpis">
                <div class="kpi-card">
                    <span class="kpi-label">Links rastreáveis</span>
                    <strong class="kpi-value"><?= number_format((int) $trackableTotal, 0, ',', '.') ?></strong>
                </div>
                <div class="kpi-card">
                    <span class="kpi-label">Cliques totais</span>
                    <strong class="kpi-value"><?= number_format((int) $trackableSummary['total_clicks'], 0, ',', '.') ?></strong>
                </div>
                <div class="kpi-card">
                    <span class="kpi-label">Visitantes únicos</span>
                    <strong class="kpi-value"><?= number_format((int) $trackableSummary['unique_clicks'], 0, ',', '.') ?></strong>
                </div>
                <div class="kpi-card">
                    <span class="kpi-label">Cliques (7 dias)</span>
                    <strong class="kpi-value"><?= number_format((int) $trackableSummary['clicks_7d'], 0, ',', '.') ?></strong>
                </div>
            </div>
            <form method="get" class="links-filter-row" style="margin-bottom: 10px;">
                <input type="hidden" name="page" value="acompanhamento">
                <input type="hidden" name="links_view" value="links_rastreaveis">
                <input type="hidden" name="rastreaveis_page" value="1">
                <select name="categoria_id" class="compact-control" aria-label="Categoria">
                    <option value="">Categoria: todas</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= e($categoria['id']) ?>" <?= $trackableFilters['categoria_id'] === $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input
                    type="text"
                    name="search"
                    class="compact-control"
                    aria-label="Pesquisar slug ou destino"
                    placeholder="Pesquisar slug ou destino"
                    value="<?= e($trackableFilters['search']) ?>"
                >
                <button type="submit" class="compact-control">Filtrar</button>
                <a class="button secondary compact-control compact-link-btn" href="index.php?page=acompanhamento&links_view=links_rastreaveis&rastreaveis_page=1">Limpar</a>
                <a class="button secondary compact-control compact-link-btn" href="<?= e($exportHref) ?>">Exportar CSV</a>
            </form>
            <div class="table-wrap">
                <table class="links-table">
                    <thead>
                        <tr>
                            <th>Slug</th>
                            <th>Destino</th>
                            <th>Senha</th>
                            <th>Categoria</th>
                            <th>Cliques</th>
                            <th>Únicos</th>
                            <th>7 dias</th>
                            <th>QR</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trackableLinks as $link): ?>
                            <tr>
                                <td><a class="code" href="<?= e(build_short_url($link['url'])) ?>" target="_blank" title="<?= e(build_short_url($link['url'])) ?>"><?= e($link['url']) ?></a></td>
                                <td class="destino-cell" title="<?= e($link['urldestino']) ?>">
                                    <button
                                        type="button"
                                        class="cell-link js-view-destino"
                                        data-destino="<?= e($link['urldestino']) ?>"
                                        aria-label="Ver destino completo"
                                    ><?= e($link['urldestino']) ?></button>
                                </td>
                                <td><?= !empty($link['senha_hash']) ? 'Sim' : 'Não' ?></td>
                                <td><?= e($link['categoria']) ?></td>
                                <td><strong><?= number_format((int) ($link['total_clicks'] ?? 0), 0, ',', '.') ?></strong></td>
                                <td><?= number_format((int) ($link['unique_clicks'] ?? 0), 0, ',', '.') ?></td>
                                <td><?= number_format((int) ($link['clicks_7d'] ?? 0), 0, ',', '.') ?></td>
                                <td>
                                    <?php if (!empty($link['qr_code_url'])): ?>
                                        <button
                                            type="button"
                                            class="result-mini-btn js-view-qr"
                                            data-qr-url="<?= e($link['qr_code_url']) ?>"
                                            data-short-url="<?= e(build_short_url($link['url'])) ?>"
                                            data-slug="<?= e($link['url']) ?>"
                                            aria-label="Ver QR Code"
                                        >QR</button>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="actions-cell">
                                    <div class="row-actions">
                                        <a
                                            class="icon-btn details-link-btn"
                                            href="index.php?page=acompanhamento-detalhes&slug=<?= urlencode($link['url']) ?>"
                                            aria-label="Ver detalhes"
                                            title="Ver detalhes"
                                        >
                                            <span class="material-symbols-outlined icon-google">search</span>
                                            <span class="details-link-text">Detalhes</span>
                                        </a>
                                        <?php if (plan_can('edit_destination', $usuario)): ?>
                                            <button
                                                type="button"
                                                class="icon-btn js-edit-link"
                                                data-slug="<?= e($link['url']) ?>"
                                                data-destino="<?= e($link['urldestino']) ?>"
                                                aria-label="Editar destino"
                                                title="Editar destino"
                                            >&#9998;</button>
                                        <?php endif; ?>
                                        <?php if (plan_can('categories', $usuario)): ?>
                                            <button
                                                type="button"
                                                class="icon-btn js-category-link"
                                                data-slug="<?= e($link['url']) ?>"
                                                data-categoria-id="<?= e((string) ($link['categoria_id'] ?? '')) ?>"
                                                aria-label="Trocar categoria"
                                                title="Trocar categoria"
                                            >&#128278;</button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="actions" style="margin-top: 12px; align-items: center;">
                <?php if ($trackablePage > 1): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($trackableQueryBase, ['rastreaveis_page' => $trackablePage - 1]))) ?>">Anterior</a>
                <?php endif; ?>
                <span class="muted">Página <?= (int) $trackablePage ?> de <?= (int) $trackableTotalPages ?> (<?= (int) $trackableTotal ?> links)</span>
                <?php if ($trackablePage < $trackableTotalPages): ?>
                    <a class="button secondary" href="index.php?<?= e(http_build_query(array_merge($trackableQueryBase, ['rastreaveis_page' => $trackablePage + 1]))) ?>">Próxima</a>
                <?php endif; ?>
            </div>
            <div id="destino-modal" class="result-modal-overlay" hidden>
                <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="destino-modal-title">
                    <button type="button" class="result-modal-close js-close-modal" data-modal="destino-modal" aria-label="Fechar">&times;</button>
                    <h3 id="destino-modal-title">URL destino</h3>
                    <div class="result-link-actions destino-actions">
                        <a class="code destino-full-link" id="destino-modal-link" href="#" target="_blank" rel="noopener"></a>
                        <button type="button" class="result-mini-btn" id="copy-destino-link">Copiar</button>
                    </div>
                </div>
            </div>
            <div id="qr-modal" class="result-modal-overlay" hidden>
                <div class="result-modal" role="dialog" aria-modal="true" aria-labelledby="qr-modal-title">
                    <button type="button" class="result-modal-close js-close-modal" data-modal="qr-modal" aria-label="Fechar">&times;</button>
                    <h3 id="qr-modal-title">QR Code</h3>
                    <div class="result-link-actions">
                        <a class="code" id="qr-modal-slug" href="#" target="_blank" rel="noopener"></a>
                        <button type="button" class="result-mini-btn" id="copy-qr-slug">Copiar</button>
                    </div>
                    <div class="result-qr">
                        <img id="qr-modal-image" src="" alt="QR Code do link curto" loading="lazy" width="220" height="220">
                        <button type="button" class="result-mini-btn" id="download-qr-modal" data-download-url="" data-filename="">Download QR Code</button>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <section class="panel links-panel bitly-like-panel">
            <h2>Estatísticas</h2>
            <?php $cmp = $summary['comparison'] ?? null; ?>
            <?php if (!empty($cmp['has_period'])): ?>
                <p class="muted" style="margin:0 0 10px;font-size:14px;">
                    Cliques no período: <strong><?= number_format((int) $cmp['current'], 0, ',', '.') ?></strong>
                    <?php if ($cmp['variation'] !== null): ?>
                        <?php $up = $cmp['variation'] >= 0; ?>
                        <span class="comparison-badge <?= $up ? 'up' : 'down' ?>" style="display:inline-block;padding:2px 8px;border-radius:8px;font-weight:700;font-size:13px;margin-left:4px;<?= $up ? 'background:rgba(74,222,128,0.14);color:#7ff0b0;' : 'background:rgba(248,113,113,0.14);color:#fca5a5;' ?>"><?= $up ? '&#8593;' : '&#8595;' ?> <?= e(number_format(abs((float) $cmp['variation']), 1, ',', '.')) ?>%</span>
                        vs período anterior (<?= number_format((int) $cmp['previous'], 0, ',', '.') ?>)
                    <?php else: ?>
                        (sem período anterior para comparar)
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <form method="get" class="links-filter-row" style="margin-bottom:12px;">
                <input type="hidden" name="page" value="acompanhamento">
                <input type="hidden" name="links_view" value="<?= e($linksView) ?>">
                <select name="periodo" class="compact-control" aria-label="Periodo">
                    <option value="">Todos</option>
                    <option value="7d" <?= ($graphFilters['periodo'] ?? '') === '7d' ? 'selected' : '' ?>>Últimos 7 dias</option>
                    <option value="30d" <?= ($graphFilters['periodo'] ?? '') === '30d' ? 'selected' : '' ?>>Últimos 30 dias</option>
                    <option value="90d" <?= ($graphFilters['periodo'] ?? '') === '90d' ? 'selected' : '' ?>>Últimos 90 dias</option>
                </select>
                <select name="categoria_id" class="compact-control" aria-label="Categoria">
                    <option value="">Categoria: todas</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= e($categoria['id']) ?>" <?= ($graphFilters['categoria_id'] ?? '') === $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($graphApps)): ?>
                <select name="app" class="compact-control" aria-label="App">
                    <option value="">App: todos</option>
                    <?php foreach ($graphApps as $app): ?>
                        <option value="<?= e($app['origem_app']) ?>" <?= ($graphFilters['app'] ?? '') === $app['origem_app'] ? 'selected' : '' ?>><?= e($app['origem_app']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <?php if (!empty($graphCountries)): ?>
                <select name="pais" class="compact-control" aria-label="Pais">
                    <option value="">Pais: todos</option>
                    <?php foreach ($graphCountries as $country): ?>
                        <option value="<?= e($country['pais']) ?>" <?= ($graphFilters['pais'] ?? '') === $country['pais'] ? 'selected' : '' ?>><?= e($country['pais']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <input type="text" name="slug" class="compact-control" aria-label="Slug" placeholder="Slug" value="<?= e($graphFilters['slug'] ?? '') ?>">
                <button type="submit" class="compact-control">Filtrar</button>
                <a class="button secondary compact-control compact-link-btn" href="index.php?page=acompanhamento&links_view=<?= e($linksView) ?>">Limpar</a>
                <a class="button secondary compact-control compact-link-btn" href="<?= e($exportHref) ?>">Exportar CSV</a>
            </form>
            <div class="graph-grid">
                <div class="card">
                    <h3>Cliques por dia</h3>
                    <div class="canvas-wrap"><div id="dayChart" style="width:100%;height:100%;"></div></div>
                </div>
                <div class="card">
                    <h3>Cliques por semana</h3>
                    <div class="canvas-wrap"><div id="weekChart" style="width:100%;height:100%;"></div></div>
                </div>
                <div class="card">
                    <h3>Cliques por mês</h3>
                    <div class="canvas-wrap"><div id="monthChart" style="width:100%;height:100%;"></div></div>
                </div>
                <div class="card">
                    <h3>Cliques por país</h3>
                    <div class="canvas-wrap"><div id="countryChart" style="width:100%;height:100%;"></div></div>
                </div>
                <div class="card">
                    <h3>Origem (app)</h3>
                    <div class="canvas-wrap"><div id="appsChart" style="width:100%;height:100%;"></div></div>
                </div>
                <?php if (plan_can('peak_hours', $usuario)): ?>
                <div class="card">
                    <h3>Horários de pico</h3>
                    <div class="canvas-wrap"><div id="peakChart" style="width:100%;height:100%;"></div></div>
                </div>
                <?php else: ?>
                <div class="card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:180px;text-align:center;">
                    <h3>Horários de pico</h3>
                    <p class="muted" style="margin:0 0 10px;">Disponível no plano Premium.</p>
                    <a class="button" href="index.php?page=assinar-premium" style="width:auto;">Fazer upgrade</a>
                </div>
                <?php endif; ?>
                <?php if (plan_can('category_metrics', $usuario)): ?>
                <div class="card">
                    <h3>Categorias</h3>
                    <div class="canvas-wrap"><div id="categoryChart" style="width:100%;height:100%;"></div></div>
                </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($summary['top_links'])): ?>
            <div style="margin-top:16px;">
                <h3 style="margin:0 0 8px;">Top links</h3>
                <table class="links-table table-dense" style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Slug</th>
                            <th>Destino</th>
                            <th>Cliques</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($summary['top_links'] as $i => $top): ?>
                            <tr>
                                <td><?= (int) ($i + 1) ?></td>
                                <td><a class="code" href="<?= e(build_short_url($top['url'])) ?>" target="_blank" title="<?= e(build_short_url($top['url'])) ?>"><?= e($top['url']) ?></a></td>
                                <td class="destino-cell" title="<?= e($top['urldestino']) ?>"><?= e(mb_strimwidth($top['urldestino'], 0, 60, '...')) ?></td>
                                <td><strong><?= number_format((int) $top['total'], 0, ',', '.') ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<script>
const dashboardData = <?= json_encode($summary, JSON_UNESCAPED_UNICODE) ?>;

let editSlug = '';
let categorySlug = '';
let deleteSlug = '';
const categorySelect = document.getElementById('category-select-input');
const categoryNewRow = document.getElementById('category-new-row');
const categoryNewInput = document.getElementById('category-new-input');
const destinoModalLink = document.getElementById('destino-modal-link');
const copyDestinoButton = document.getElementById('copy-destino-link');
const qrModalSlug = document.getElementById('qr-modal-slug');
const copyQrSlugButton = document.getElementById('copy-qr-slug');
const qrModalImage = document.getElementById('qr-modal-image');
const downloadQrModalButton = document.getElementById('download-qr-modal');

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.hidden = false;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.hidden = true;
}

document.querySelectorAll('.js-close-modal').forEach((button) => {
    button.addEventListener('click', () => closeModal(button.dataset.modal || ''));
});

document.querySelectorAll('.modal-backdrop').forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.hidden = true;
        }
    });
});
document.querySelectorAll('.result-modal-overlay').forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.hidden = true;
        }
    });
});

document.querySelectorAll('.js-edit-link').forEach((button) => {
    button.addEventListener('click', () => {
        editSlug = button.dataset.slug || '';
        const currentDestino = button.dataset.destino || '';
        const input = document.getElementById('edit-destino-input');
        if (!input) return;
        input.value = currentDestino;
        openModal('edit-destino-modal');
        input.focus();
    });
});

document.querySelector('.js-save-edit-destino')?.addEventListener('click', () => {
    const input = document.getElementById('edit-destino-input');
    const form = document.getElementById('edit-link-form');
    if (!input || !form) return;
    const destinoFinal = input.value.trim();
    if (destinoFinal === '') return;
    form.querySelector('input[name="slug_alvo"]').value = editSlug;
    form.querySelector('input[name="novo_destino"]').value = destinoFinal;
    form.submit();
});

document.querySelectorAll('.js-category-link').forEach((button) => {
    button.addEventListener('click', () => {
        categorySlug = button.dataset.slug || '';
        const currentCategoryId = button.dataset.categoriaId || '';
        if (!categorySelect) return;
        categorySelect.value = currentCategoryId;
        if (categoryNewInput) {
            categoryNewInput.value = '';
        }
        if (categoryNewRow) {
            categoryNewRow.hidden = true;
        }
        openModal('category-modal');
        categorySelect.focus();
    });
});

document.querySelector('.js-save-category')?.addEventListener('click', () => {
    const form = document.getElementById('category-link-form');
    if (!categorySelect || !form) return;
    const isNewCategory = categorySelect.value === '__nova__';
    const novaCategoriaNome = (categoryNewInput?.value || '').trim();
    if (isNewCategory && novaCategoriaNome === '') return;
    form.querySelector('input[name="slug_categoria"]').value = categorySlug;
    form.querySelector('input[name="nova_categoria_id"]').value = categorySelect.value;
    form.querySelector('input[name="nova_categoria_nome"]').value = isNewCategory ? novaCategoriaNome : '';
    form.submit();
});

categorySelect?.addEventListener('change', () => {
    const isNewCategory = categorySelect.value === '__nova__';
    if (categoryNewRow) {
        categoryNewRow.hidden = !isNewCategory;
    }
    if (categoryNewInput) {
        if (isNewCategory) {
            categoryNewInput.focus();
        } else {
            categoryNewInput.value = '';
        }
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    closeModal('edit-destino-modal');
    closeModal('category-modal');
    closeModal('delete-modal');
    closeModal('destino-modal');
    closeModal('qr-modal');
});

document.querySelectorAll('.js-delete-link').forEach((button) => {
    button.addEventListener('click', () => {
        deleteSlug = button.dataset.slug || '';
        openModal('delete-modal');
    });
});

document.querySelector('.js-confirm-delete')?.addEventListener('click', () => {
    const form = document.getElementById('delete-link-form');
    if (!form || deleteSlug === '') return;
    form.querySelector('input[name="slug_delete"]').value = deleteSlug;
    form.submit();
});

document.querySelectorAll('.js-view-destino').forEach((button) => {
    button.addEventListener('click', () => {
        const destino = button.dataset.destino || '';
        if (!destinoModalLink || !destino) return;
        destinoModalLink.href = destino;
        destinoModalLink.textContent = destino;
        openModal('destino-modal');
    });
});

copyDestinoButton?.addEventListener('click', async () => {
    const text = destinoModalLink?.textContent || '';
    if (!text) return;
    try {
        await navigator.clipboard.writeText(text);
        copyDestinoButton.textContent = 'Copiado!';
        setTimeout(() => { copyDestinoButton.textContent = 'Copiar'; }, 1200);
    } catch (error) {
        copyDestinoButton.textContent = 'Falhou';
        setTimeout(() => { copyDestinoButton.textContent = 'Copiar'; }, 1200);
    }
});

document.querySelectorAll('.js-view-qr').forEach((button) => {
    button.addEventListener('click', () => {
        const qrUrl = button.dataset.qrUrl || '';
        const shortUrl = button.dataset.shortUrl || '';
        const slug = button.dataset.slug || 'qrcode';
        if (!qrUrl || !shortUrl || !qrModalSlug || !qrModalImage || !downloadQrModalButton) return;
        qrModalSlug.href = shortUrl;
        qrModalSlug.textContent = shortUrl;
        qrModalImage.src = qrUrl;
        downloadQrModalButton.dataset.downloadUrl = qrUrl;
        downloadQrModalButton.dataset.filename = `qrcode-${slug}.png`;
        openModal('qr-modal');
    });
});

copyQrSlugButton?.addEventListener('click', async () => {
    const text = qrModalSlug?.textContent || '';
    if (!text) return;
    try {
        await navigator.clipboard.writeText(text);
        copyQrSlugButton.textContent = 'Copiado!';
        setTimeout(() => { copyQrSlugButton.textContent = 'Copiar'; }, 1200);
    } catch (error) {
        copyQrSlugButton.textContent = 'Falhou';
        setTimeout(() => { copyQrSlugButton.textContent = 'Copiar'; }, 1200);
    }
});

downloadQrModalButton?.addEventListener('click', async () => {
    const url = downloadQrModalButton.dataset.downloadUrl || '';
    const filename = downloadQrModalButton.dataset.filename || 'qrcode.png';
    if (!url) return;
    try {
        const response = await fetch(url, { mode: 'cors' });
        if (!response.ok) {
            throw new Error('download_error');
        }
        const blob = await response.blob();
        const blobUrl = URL.createObjectURL(blob);
        const a = document.createElement('a');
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

function renderChart(id, type, labels, values, color) {
    const element = document.getElementById(id);
    if (!element) return;
    const chart = echarts.init(element);
    const isPie = type === 'pie' || type === 'doughnut';
    const axisLabel = { color: '#a9bcb0' };
    const option = {
        tooltip: { trigger: isPie ? 'item' : 'axis', backgroundColor: '#121a16', borderColor: '#25312b', textStyle: { color: '#e8efe9' } },
        grid: isPie ? null : { left: 40, right: 16, top: 24, bottom: 28 },
        xAxis: isPie ? null : { type: 'category', data: labels, axisLabel },
        yAxis: isPie ? null : { type: 'value', minInterval: 1, axisLabel, splitLine: { lineStyle: { color: '#22302a' } } },
        series: isPie ? [{
            type: 'pie',
            radius: type === 'doughnut' ? ['45%', '70%'] : '70%',
            itemStyle: { borderColor: '#121a16', borderWidth: 2 },
            label: { show: true, fontSize: 12, color: '#d6e6dc' },
            data: labels.map((name, i) => ({ name, value: Number(values[i]) || 0, itemStyle: { color: Array.isArray(color) ? color[i % color.length] : color } }))
        }] : [{
            type,
            data: values,
            smooth: type === 'line',
            symbolSize: 6,
            lineStyle: { color, width: 2 },
            itemStyle: { color, borderColor: color, borderRadius: [3, 3, 0, 0] },
            label: { show: true, position: 'top', fontSize: 11, color: '#d6e6dc', fontWeight: 700 },
            areaStyle: type === 'line' ? { color: color + '33' } : null
        }]
    };
    chart.setOption(option);
    window.dashboardCharts = window.dashboardCharts || [];
    window.dashboardCharts.push(chart);
}
renderChart('dayChart', 'line', dashboardData.by_day.map(i => i.dia), dashboardData.by_day.map(i => Number(i.total)), '#34d399');
renderChart('weekChart', 'line', dashboardData.by_week.map(i => 'S' + i.semana), dashboardData.by_week.map(i => Number(i.total)), '#fbbf24');
renderChart('monthChart', 'line', dashboardData.by_month.map(i => i.mes), dashboardData.by_month.map(i => Number(i.total)), '#3b82f6');
renderChart('countryChart', 'bar', dashboardData.countries.map(i => i.pais), dashboardData.countries.map(i => Number(i.total)), '#94a3b8');
renderChart('appsChart', 'doughnut', dashboardData.apps.map(i => i.origem_app), dashboardData.apps.map(i => Number(i.total)), ['#34d399', '#3b82f6', '#fbbf24', '#fb7185', '#a78bfa', '#14b8a6']);
renderChart('peakChart', 'bar', dashboardData.peak_hours.map(i => i.hora + 'h'), dashboardData.peak_hours.map(i => Number(i.total)), '#a78bfa');
renderChart('categoryChart', 'pie', dashboardData.category_metrics.map(i => i.categoria), dashboardData.category_metrics.map(i => Number(i.total)), ['#34d399', '#3b82f6', '#fbbf24', '#fb7185', '#a78bfa']);
window.addEventListener('resize', () => {
    (window.dashboardCharts || []).forEach((chart) => chart.resize());
});
</script>
</body>
</html>






