<?php
include __DIR__ . '/../../config/auth.php';

$usuario = current_user();
if ($usuario) {
    include __DIR__ . '/home-logado.php';
    return;
}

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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seurl - Encurtador de URL</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <div class="canvas-wrap"><canvas id="publicClicks"></canvas></div>
            </div>
            <div class="card">
                <p id="totalLinksTitle">Encurtamentos recentes</p>
                <div class="canvas-wrap"><canvas id="publicLinks"></canvas></div>
            </div>
            <div class="card">
                <p>Cliques por cidade (top 5)</p>
                <div class="canvas-wrap"><canvas id="publicClicksCityTop"></canvas></div>
            </div>
            <div class="card">
                <p>Encurtamentos por cidade (top 5)</p>
                <div class="canvas-wrap"><canvas id="publicLinksCityTop"></canvas></div>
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
            <div class="card plan-card">
                <h3>Conta premium</h3>
                <p class="plan-price"><?= e($premiumPrice) ?></p>
                <button type="button" class="button secondary plan-cta" disabled style="border-color:#9ca3af;color:#6b7280;background:#f3f4f6;cursor:not-allowed;">Em breve</button>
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
            <div class="card">
                <h3>O que é um encurtador de URL?</h3>
                <p>Um encurtador de URL converte links longos em versões menores, mais limpas e fáceis de compartilhar.</p>
                <h3>Quando usar links curtos?</h3>
                <p>Campanhas digitais, redes sociais, WhatsApp, vídeos, QR Codes, e-mails e materiais impressos.</p>
                <h3>Como funciona no Seurl?</h3>
                <p>Usuários anônimos criam links simples. Contas grátis e premium liberam recursos extras conforme o plano.</p>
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

    new Chart(document.getElementById('publicClicks'), {
        type: 'line',
        data: {
            labels: data.cc7.datas,
            datasets: [{
                label: 'Cliques',
                data: data.cc7.contagens,
                borderColor: '#5A6230',
                backgroundColor: 'rgba(90,98,48,0.18)',
                fill: true,
                tension: 0.25
            }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById('publicLinks'), {
        type: 'bar',
        data: {
            labels: data.e7.datas,
            datasets: [{ label: 'Links', data: data.e7.contagens, backgroundColor: '#748268' }]
        },
        options: { responsive: true }
    });

    const totalClicksTitle = document.getElementById('totalClicksTitle');
    if (totalClicksTitle) {
        totalClicksTitle.textContent = 'Cliques recentes - Total: ' + (data.total_clicks || 0);
    }

    const totalLinksTitle = document.getElementById('totalLinksTitle');
    if (totalLinksTitle) {
        totalLinksTitle.textContent = 'Encurtamentos recentes - Total: ' + (data.total_links || 0);
    }

    new Chart(document.getElementById('publicClicksCityTop'), {
        type: 'bar',
        data: {
            labels: data.cidades_clicks_top5.labels,
            datasets: [{
                label: 'Cliques',
                data: data.cidades_clicks_top5.valores,
                backgroundColor: '#5A6230'
            }]
        },
        options: { responsive: true, indexAxis: 'y' }
    });

    new Chart(document.getElementById('publicLinksCityTop'), {
        type: 'bar',
        data: {
            labels: data.cidades_links_top5.labels,
            datasets: [{
                label: 'Encurtamentos',
                data: data.cidades_links_top5.valores,
                backgroundColor: '#748268'
            }]
        },
        options: { responsive: true, indexAxis: 'y' }
    });
}
loadPublicCharts();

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
</body>
</html>
