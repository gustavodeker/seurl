<?php
if (!function_exists('current_user')) {
    include __DIR__ . '/../../config/auth.php';
}

$usuario = current_user();
if (!$usuario) {
    redirect_to('home');
}

$linkGerado = null;
$categorias = list_user_categories($usuario['id']);
$plan = current_plan($usuario);
$trackedCount = tracked_links_count($usuario['id']);
$trackingLimit = plan_shared_links_limit($plan);
$trackingLimitReached = ($trackingLimit > 0 && $trackedCount >= $trackingLimit);
$tiposPermitidos = ['anonimo', 'sem_acompanhamento', 'com_acompanhamento'];
$tipoSelecionado = query('tipo_link', 'anonimo');
if (!in_array($tipoSelecionado, $tiposPermitidos, true)) {
    $tipoSelecionado = 'anonimo';
}

if (is_post()) {
    $tipoSelecionado = input('tipo_link', 'anonimo');
    if (!in_array($tipoSelecionado, $tiposPermitidos, true)) {
        $error = 'Tipo inválido.';
        $linkGerado = null;
    } else {
        if ($tipoSelecionado === 'anonimo') {
            [$linkGerado, $error] = create_link([
                'urldestino' => input('urldestino', ''),
            ], null);
        } else {
            if ($tipoSelecionado === 'com_acompanhamento' && $trackingLimitReached) {
                $error = 'Limite do plano atingido para links com acompanhamento.';
                $linkGerado = null;
            } else {
                [$linkGerado, $error] = create_link([
                    'urldestino' => input('urldestino', ''),
                    'tipo_link' => $tipoSelecionado,
                    'slug' => input('slug', ''),
                    'senha_link' => input('senha_link', ''),
                    'expira_em' => input('expira_em', ''),
                    'categoria_id' => input('categoria_id', ''),
                    'categoria_nova' => input('categoria_nova', ''),
                    'gerar_qrcode' => input('gerar_qrcode', '0'),
                    'tracking_ativo' => $tipoSelecionado === 'com_acompanhamento' ? '1' : '0',
                ], $usuario);
            }
        }
    }

    if (!empty($error)) {
        flash('error', $error);
    } else {
        flash('success', 'Link gerado com sucesso.');
    }
}

$messages = consume_flash();
$minExpirationInput = date('Y-m-d\TH:i', time() + LINK_EXPIRES_MIN_SECONDS);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seurl - Encurtador de URL</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main home-main home-main-logged">
    <div class="container grid">
        <section class="hero">
            <div class="card">
                <h2>Novo link</h2>
                <?php foreach ($messages as $message): ?>
                    <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
                <?php endforeach; ?>
                <form method="post" class="grid link-form-compact">
                    <?= csrf_field() ?>
                    <div class="form-row">
                        <label>Tipo</label>
                        <select name="tipo_link" id="tipo_link">
                            <option value="anonimo" <?= $tipoSelecionado === 'anonimo' ? 'selected' : '' ?>>Anônimo</option>
                            <option value="sem_acompanhamento" <?= $tipoSelecionado === 'sem_acompanhamento' ? 'selected' : '' ?>>Sem acompanhamento</option>
                            <option value="com_acompanhamento" <?= $tipoSelecionado === 'com_acompanhamento' ? 'selected' : '' ?> <?= $trackingLimitReached ? 'disabled' : '' ?>>Com acompanhamento</option>
                        </select>
                    </div>
                    <?php if ($trackingLimitReached): ?>
                        <p class="form-help">Limite de links com acompanhamento atingido no plano.</p>
                    <?php endif; ?>
                    <div class="form-row">
                        <label>URL destino</label>
                        <input type="url" name="urldestino" placeholder="https://exemplo.com" value="<?= e(input('urldestino', '')) ?>" maxlength="2048" required>
                    </div>
                    <?php if (plan_can('custom_slug', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Slug personalizada</label>
                            <input type="text" name="slug" placeholder="minha-url" value="<?= e(input('slug', '')) ?>" minlength="3" maxlength="40" pattern="[A-Za-z0-9_-]{3,40}" title="Use apenas letras, números, traço e underline.">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('password', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Senha no link</label>
                            <input type="password" name="senha_link" placeholder="Opcional" value="<?= e(input('senha_link', '')) ?>" minlength="4" maxlength="20" pattern="[A-Za-z0-9]{4,20}" title="Use apenas letras e números (4 a 20 caracteres).">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('expiration', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Expira em</label>
                            <input type="datetime-local" name="expira_em" min="<?= e($minExpirationInput) ?>" step="60" value="<?= e(input('expira_em', '')) ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('categories', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Categoria</label>
                            <?php $selectedCategoria = input('categoria_id', ''); ?>
                            <select name="categoria_id" id="categoria_id">
                                <option value="">Sem categoria</option>
                                <option value="__nova__" <?= $selectedCategoria === '__nova__' ? 'selected' : '' ?>>+ Nova categoria</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?= e($categoria['id']) ?>" <?= $selectedCategoria === $categoria['id'] ? 'selected' : '' ?>><?= e($categoria['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row mode-advanced" id="categoria_nova_row" style="display:none;">
                            <label>Nova categoria</label>
                            <input
                                type="text"
                                name="categoria_nova"
                                id="categoria_nova"
                                placeholder="Digite uma nova categoria"
                                minlength="4"
                                maxlength="20"
                                pattern="[A-Za-z0-9]{4,20}"
                                title="Use apenas letras e números (4 a 20 caracteres)."
                                value="<?= e(input('categoria_nova', '')) ?>"
                            >
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('qrcode', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Gerar QR Code</label>
                            <?php $gerarQrcode = input('gerar_qrcode', '0'); ?>
                            <select name="gerar_qrcode" id="gerar_qrcode">
                                <option value="0" <?= $gerarQrcode !== '1' ? 'selected' : '' ?>>Não</option>
                                <option value="1" <?= $gerarQrcode === '1' ? 'selected' : '' ?>>Sim</option>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-actions">
                        <button type="submit" id="submit_link">Encurtar</button>
                    </div>
                </form>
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
            <?php if (!empty($linkGerado['qr_code_url'])): ?>
                <div class="result-qr">
                    <img
                        src="<?= e($linkGerado['qr_code_url']) ?>"
                        alt="QR Code do link curto"
                        loading="lazy"
                        width="220"
                        height="220"
                    >
                    <button
                        type="button"
                        class="result-mini-btn"
                        id="download-qr"
                        data-download-url="<?= e($linkGerado['qr_code_url']) ?>"
                        data-filename="qrcode-<?= e($linkGerado['url']) ?>.png"
                    >Download QR Code</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<script>
(function () {
    const tipo = document.getElementById('tipo_link');
    const submit = document.getElementById('submit_link');
    const categoriaSelect = document.getElementById('categoria_id');
    const categoriaNova = document.getElementById('categoria_nova');
    const categoriaNovaRow = document.getElementById('categoria_nova_row');
    const advancedRows = Array.from(document.querySelectorAll('.mode-advanced'));
    if (!tipo || !submit) {
        return;
    }

    function syncTipoToUrl() {
        const url = new URL(window.location.href);
        if (tipo.value === 'anonimo') {
            url.searchParams.delete('tipo_link');
        } else {
            url.searchParams.set('tipo_link', tipo.value);
        }
        window.history.replaceState({}, '', url.toString());
    }

    function updateFormMode() {
        const isAnonimo = tipo.value === 'anonimo';
        advancedRows.forEach((row) => {
            row.style.display = isAnonimo ? 'none' : '';
        });
        submit.textContent = isAnonimo ? 'Encurtar' : 'Salvar link';
        if (isAnonimo && categoriaNova && categoriaNovaRow) {
            categoriaNova.required = false;
            categoriaNovaRow.style.display = 'none';
        }
    }

    function updateCategoriaInput() {
        if (!categoriaSelect || !categoriaNova || !categoriaNovaRow) {
            return;
        }

        const isNova = tipo.value !== 'anonimo' && categoriaSelect.value === '__nova__';
        categoriaNovaRow.style.display = isNova ? '' : 'none';
        categoriaNova.required = isNova;
        if (!isNova) {
            categoriaNova.value = '';
        }
    }

    updateFormMode();
    updateCategoriaInput();
    syncTipoToUrl();

    tipo.addEventListener('change', function () {
        updateFormMode();
        updateCategoriaInput();
        syncTipoToUrl();
    });

    if (categoriaSelect) {
        categoriaSelect.addEventListener('change', updateCategoriaInput);
    }

    function initResultModal() {
        const overlay = document.getElementById('result-modal-overlay');
        if (!overlay) {
            return;
        }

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
                if (!text) {
                    return;
                }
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

        const downloadButton = document.getElementById('download-qr');
        if (downloadButton) {
            downloadButton.addEventListener('click', async function () {
                const url = downloadButton.getAttribute('data-download-url') || '';
                const filename = downloadButton.getAttribute('data-filename') || 'qrcode.png';
                if (!url) {
                    return;
                }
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
        }
    }

    initResultModal();
})();
</script>
</body>
</html>
