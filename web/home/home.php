<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seurl</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container grid">
        <section class="hero grid grid-2">
            <div>
                <p class="muted">Plano anônimo: links simples ilimitados</p>
                <h1>Encurtador com planos grátis e premium manual</h1>
                <p>Cadastre-se para rastreamento, expiração, senha, QR Code, dashboard e administração manual de plano.</p>
                <div class="actions">
                    <?php if ($usuario): ?>
                        <a class="button" href="index.php?page=dashboard">Abrir dashboard</a>
                    <?php else: ?>
                        <a class="button" href="index.php?page=cadastro">Criar conta grátis</a>
                        <a class="button secondary" href="index.php?page=login">Entrar</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card">
                <h2>Link simples</h2>
                <?php foreach ($messages as $message): ?>
                    <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
                <?php endforeach; ?>
                <form method="post" class="grid">
                    <div>
                        <label>URL de destino</label>
                        <input type="url" name="url" required>
                    </div>
                    <button type="submit">Encurtar</button>
                </form>
                <?php if ($linkGerado): ?>
                    <p>Resultado</p>
                    <p><a class="code" href="<?= e(build_short_url($linkGerado['url'])) ?>" target="_blank"><?= e(build_short_url($linkGerado['url'])) ?></a></p>
                <?php endif; ?>
            </div>
        </section>

        <section class="grid grid-3">
            <div class="card"><p class="muted">Plano grátis</p><p>10 links com acompanhamento, expiração, senha e QR Code.</p></div>
            <div class="card"><p class="muted">Plano premium</p><p>Links rastreáveis ilimitados, categorias, slug customizada, edição e métricas extras.</p></div>
            <div class="card"><p class="muted">Sessão única</p><p>Novo login encerra a sessão anterior do mesmo usuário.</p></div>
        </section>

        <section class="panel grid grid-2">
            <div class="card canvas-wrap"><canvas id="publicClicks"></canvas></div>
            <div class="card canvas-wrap"><canvas id="publicLinks"></canvas></div>
        </section>
    </div>
</main>
<script>
async function loadPublicCharts() {
    const response = await fetch('web/home/charts_data.php');
    if (!response.ok) return;
    const data = await response.json();

    new Chart(document.getElementById('publicClicks'), {
        type: 'line',
        data: {
            labels: data.cc7.datas,
            datasets: [{ label: 'Cliques', data: data.cc7.contagens, borderColor: '#b44c2f', backgroundColor: 'rgba(180,76,47,.18)', fill: true }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById('publicLinks'), {
        type: 'bar',
        data: {
            labels: data.e7.datas,
            datasets: [{ label: 'Links', data: data.e7.contagens, backgroundColor: '#1f7a47' }]
        },
        options: { responsive: true }
    });
}
loadPublicCharts();
</script>
</body>
</html>
