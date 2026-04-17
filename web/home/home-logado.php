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
$trackingLimitReached = ($plan === 'gratis' && $trackedCount >= TRACKING_FREE_LIMIT);
$tiposPermitidos = ['anonimo', 'sem_acompanhamento', 'com_acompanhamento'];
$tipoSelecionado = query('tipo_link', 'anonimo');
if (!in_array($tipoSelecionado, $tiposPermitidos, true)) {
    $tipoSelecionado = 'anonimo';
}

if (is_post()) {
    $tipoSelecionado = input('tipo_link', 'anonimo');
    if (!in_array($tipoSelecionado, $tiposPermitidos, true)) {
        $tipoSelecionado = 'anonimo';
    }

    if ($tipoSelecionado === 'anonimo') {
        [$linkGerado, $error] = create_link([
            'urldestino' => input('urldestino', ''),
        ], null);
    } else {
        if ($tipoSelecionado === 'com_acompanhamento' && $trackingLimitReached) {
            $error = 'Limite do plano gratis atingido para links com acompanhamento.';
            $linkGerado = null;
        } else {
            [$linkGerado, $error] = create_link([
                'urldestino' => input('urldestino', ''),
                'slug' => input('slug', ''),
                'senha_link' => input('senha_link', ''),
                'expira_em' => input('expira_em', ''),
                'categoria_id' => input('categoria_id', ''),
                'categoria_nova' => input('categoria_nova', ''),
                'tracking_ativo' => $tipoSelecionado === 'com_acompanhamento' ? '1' : '0',
            ], $usuario);
        }
    }

    if (!empty($error)) {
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
                    <div class="form-row">
                        <label>Tipo</label>
                        <select name="tipo_link" id="tipo_link">
                            <option value="anonimo" <?= $tipoSelecionado === 'anonimo' ? 'selected' : '' ?>>Anonimo</option>
                            <option value="sem_acompanhamento" <?= $tipoSelecionado === 'sem_acompanhamento' ? 'selected' : '' ?>>Sem acompanhamento</option>
                            <option value="com_acompanhamento" <?= $tipoSelecionado === 'com_acompanhamento' ? 'selected' : '' ?> <?= $trackingLimitReached ? 'disabled' : '' ?>>Com acompanhamento</option>
                        </select>
                    </div>
                    <?php if ($trackingLimitReached): ?>
                        <p class="form-help">Limite de links com acompanhamento atingido no plano gratis.</p>
                    <?php endif; ?>
                    <div class="form-row">
                        <label>URL destino</label>
                        <input type="url" name="urldestino" placeholder="https://exemplo.com" value="<?= e(input('urldestino', '')) ?>" required>
                    </div>
                    <?php if (plan_can('custom_slug', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Slug personalizada</label>
                            <input type="text" name="slug" placeholder="minha-url" value="<?= e(input('slug', '')) ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('password', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Senha no link</label>
                            <input type="text" name="senha_link" placeholder="Opcional" value="<?= e(input('senha_link', '')) ?>">
                        </div>
                    <?php endif; ?>
                    <?php if (plan_can('expiration', $usuario)): ?>
                        <div class="form-row mode-advanced">
                            <label>Expira em</label>
                            <input type="datetime-local" name="expira_em" value="<?= e(input('expira_em', '')) ?>">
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
                                value="<?= e(input('categoria_nova', '')) ?>"
                            >
                        </div>
                    <?php endif; ?>
                    <div class="form-actions">
                        <button type="submit" id="submit_link">Encurtar</button>
                    </div>
                </form>
                <?php if ($linkGerado): ?>
                    <div style="margin-top:12px;">
                        <p>Sua URL curta:</p>
                        <p><a class="code" href="<?= e(build_short_url($linkGerado['url'])) ?>" target="_blank"><?= e(build_short_url($linkGerado['url'])) ?></a></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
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
})();
</script>
</body>
</html>
