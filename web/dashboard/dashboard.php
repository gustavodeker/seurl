<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
$usuario = current_user();

if (is_post()) {
    $action = input('action', '');

    if ($action === 'create_link') {
        [$link, $error] = create_link([
            'urldestino' => input('urldestino', ''),
            'slug' => input('slug', ''),
            'senha_link' => input('senha_link', ''),
            'expira_em' => input('expira_em', ''),
            'categoria_id' => input('categoria_id', ''),
            'tracking_ativo' => input('tracking_ativo', ''),
        ], $usuario);
        if ($error) {
            flash('error', $error);
        } else {
            flash('success', 'Link criado: ' . build_short_url($link['url']));
        }
        redirect_to('dashboard');
    }

    if ($action === 'create_category') {
        $error = create_category($usuario, input('nome_categoria', ''));
        flash($error ? 'error' : 'success', $error ?: 'Categoria criada.');
        redirect_to('dashboard');
    }

    if ($action === 'edit_link') {
        $error = update_link_destination($usuario, input('slug_alvo', ''), input('novo_destino', ''));
        flash($error ? 'error' : 'success', $error ?: 'Destino atualizado.');
        redirect_to('dashboard');
    }

    if ($action === 'update_category') {
        $error = update_link_category($usuario, input('slug_categoria', ''), input('nova_categoria_id', ''));
        flash($error ? 'error' : 'success', $error ?: 'Categoria atualizada.');
        redirect_to('dashboard');
    }

    if ($action === 'delete_link') {
        $error = delete_link($usuario, input('slug_delete', ''));
        flash($error ? 'error' : 'success', $error ?: 'Link excluído.');
        redirect_to('dashboard');
    }
}

$filters = [
    'periodo' => query('periodo', ''),
    'categoria_id' => query('categoria_id', ''),
    'app' => query('app', ''),
    'pais' => query('pais', ''),
];
$messages = consume_flash();
$categorias = list_user_categories($usuario['id']);
$links = list_user_links($usuario, $filters);
$plan = current_plan($usuario);
$summary = dashboard_summary($usuario, $filters);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container grid">
        <section class="panel grid grid-3">
            <div class="card"><p class="muted">Plano</p><p class="stat"><?= e(strtoupper($plan)) ?></p></div>
            <div class="card"><p class="muted">Links ativos</p><p class="stat"><?= (int) $summary['total_links'] ?></p></div>
            <div class="card"><p class="muted">Cliques</p><p class="stat"><?= (int) $summary['total_clicks'] ?></p></div>
        </section>

        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel grid grid-2">
            <div class="card">
                <h2>Novo link</h2>
                <form method="post" class="grid">
                    <input type="hidden" name="action" value="create_link">
                    <div>
                        <label>URL destino</label>
                        <input type="url" name="urldestino" required>
                    </div>
                    <div>
                        <label>Acompanhamento</label>
                        <select name="tracking_ativo">
                            <option value="1">Com tracking</option>
                            <option value="0">Simples</option>
                        </select>
                    </div>
                    <?php if (plan_can('custom_slug', $usuario)): ?>
                        <div>
                            <label>Slug personalizada</label>
                            <input type="text" name="slug">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('password', $usuario)): ?>
                        <div>
                            <label>Senha no link</label>
                            <input type="text" name="senha_link">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('expiration', $usuario)): ?>
                        <div>
                            <label>Expira em</label>
                            <input type="datetime-local" name="expira_em">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('categories', $usuario)): ?>
                        <div>
                            <label>Categoria</label>
                            <select name="categoria_id">
                                <option value="">Sem categoria</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?= e($categoria['id']) ?>"><?= e($categoria['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <button type="submit">Salvar link</button>
                </form>
            </div>

            <div class="card">
                <h2>Filtros</h2>
                <form method="get" class="grid">
                    <input type="hidden" name="page" value="dashboard">
                    <div>
                        <label>Período</label>
                        <select name="periodo">
                            <option value="">Tudo</option>
                            <option value="7d" <?= $filters['periodo'] === '7d' ? 'selected' : '' ?>>7 dias</option>
                            <option value="30d" <?= $filters['periodo'] === '30d' ? 'selected' : '' ?>>30 dias</option>
                            <option value="90d" <?= $filters['periodo'] === '90d' ? 'selected' : '' ?>>90 dias</option>
                        </select>
                    </div>
                    <div>
                        <label>Categoria</label>
                        <select name="categoria_id">
                            <option value="">Todas</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= e($categoria['id']) ?>" <?= $filters['categoria_id'] === $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>App</label>
                        <select name="app">
                            <option value="">Todos</option>
                            <?php foreach (['whatsapp', 'youtube', 'facebook', 'instagram', 'outros'] as $app): ?>
                                <option value="<?= e($app) ?>" <?= $filters['app'] === $app ? 'selected' : '' ?>><?= e($app) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>Pa?s</label>
                        <input type="text" name="pais" value="<?= e($filters['pais']) ?>">
                    </div>
                    <button type="submit">Aplicar</button>
                </form>
                <div class="actions" style="margin-top: 12px;">
                    <a class="button secondary" href="index.php?page=export_csv&periodo=<?= e($filters['periodo']) ?>&categoria_id=<?= e($filters['categoria_id']) ?>&app=<?= e($filters['app']) ?>&pais=<?= e($filters['pais']) ?>">Exportar CSV</a>
                </div>
                <?php if (plan_can('categories', $usuario)): ?>
                    <hr>
                    <h3>Categorias</h3>
                    <form method="post" class="grid">
                        <input type="hidden" name="action" value="create_category">
                        <div>
                            <label>Nome</label>
                            <input type="text" name="nome_categoria">
                        </div>
                        <button type="submit">Criar categoria</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

        <section class="panel grid grid-2">
            <div class="card canvas-wrap"><canvas id="appsChart"></canvas></div>
            <div class="card canvas-wrap"><canvas id="dayChart"></canvas></div>
            <div class="card canvas-wrap"><canvas id="countryChart"></canvas></div>
            <div class="card canvas-wrap"><canvas id="weekChart"></canvas></div>
            <div class="card canvas-wrap"><canvas id="monthChart"></canvas></div>
            <?php if (plan_can('peak_hours', $usuario)): ?>
                <div class="card canvas-wrap"><canvas id="peakChart"></canvas></div>
            <?php endif; ?>
            <?php if (plan_can('category_metrics', $usuario)): ?>
                <div class="card canvas-wrap"><canvas id="categoryChart"></canvas></div>
            <?php endif; ?>
        </section>

        <section class="panel">
            <h2>Links</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Slug</th>
                            <th>Destino</th>
                            <th>Plano</th>
                            <th>Categoria</th>
                            <th>QR</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($links as $link): ?>
                            <tr>
                                <td><a class="code" href="<?= e(build_short_url($link['url'])) ?>" target="_blank"><?= e($link['url']) ?></a></td>
                                <td><?= e($link['urldestino']) ?></td>
                                <td><?= (int) $link['tracking_ativo'] === 1 ? 'Rastreável' : 'Simples' ?></td>
                                <td><?= e($link['categoria']) ?></td>
                                <td>
                                    <?php if (!empty($link['qr_code_url'])): ?>
                                        <a href="<?= e($link['qr_code_url']) ?>" target="_blank">QR</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="action" value="delete_link">
                                        <input type="hidden" name="slug_delete" value="<?= e($link['url']) ?>">
                                        <button type="submit" class="secondary">Excluir</button>
                                    </form>
                                    <?php if (plan_can('edit_destination', $usuario)): ?>
                                        <form method="post" class="inline-form" style="margin-top:8px;">
                                            <input type="hidden" name="action" value="edit_link">
                                            <input type="hidden" name="slug_alvo" value="<?= e($link['url']) ?>">
                                            <input type="url" name="novo_destino" placeholder="Novo destino" required>
                                            <button type="submit" class="secondary">Editar</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (plan_can('categories', $usuario)): ?>
                                        <form method="post" class="inline-form" style="margin-top:8px;">
                                            <input type="hidden" name="action" value="update_category">
                                            <input type="hidden" name="slug_categoria" value="<?= e($link['url']) ?>">
                                            <select name="nova_categoria_id">
                                                <option value="">Sem categoria</option>
                                                <?php foreach ($categorias as $categoria): ?>
                                                    <option value="<?= e($categoria['id']) ?>" <?= ($link['categoria_id'] === $categoria['id']) ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="secondary">Trocar</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<script>
const dashboardData = <?= json_encode($summary, JSON_UNESCAPED_UNICODE) ?>;
function renderChart(id, type, labels, values, color) {
    const element = document.getElementById(id);
    if (!element) return;
    new Chart(element, {
        type,
        data: { labels, datasets: [{ data: values, label: id, backgroundColor: color, borderColor: color }] },
        options: { responsive: true }
    });
}
renderChart('appsChart', 'doughnut', dashboardData.apps.map(i => i.origem_app), dashboardData.apps.map(i => Number(i.total)), ['#b44c2f','#1f7a47','#234f8b','#d49a1f','#7d5a50']);
renderChart('dayChart', 'line', dashboardData.by_day.map(i => i.dia), dashboardData.by_day.map(i => Number(i.total)), '#b44c2f');
renderChart('countryChart', 'bar', dashboardData.countries.map(i => i.pais), dashboardData.countries.map(i => Number(i.total)), '#1f7a47');
renderChart('weekChart', 'line', dashboardData.by_week.map(i => 'S' + i.semana), dashboardData.by_week.map(i => Number(i.total)), '#7d5a50');
renderChart('monthChart', 'line', dashboardData.by_month.map(i => i.mes), dashboardData.by_month.map(i => Number(i.total)), '#d49a1f');
renderChart('peakChart', 'bar', dashboardData.peak_hours.map(i => i.hora + 'h'), dashboardData.peak_hours.map(i => Number(i.total)), '#234f8b');
renderChart('categoryChart', 'pie', dashboardData.category_metrics.map(i => i.categoria), dashboardData.category_metrics.map(i => Number(i.total)), ['#b44c2f','#1f7a47','#234f8b','#d49a1f','#7d5a50']);
</script>
</body>
</html>
