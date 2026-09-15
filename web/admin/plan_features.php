<?php
include __DIR__ . '/../../config/auth.php';
require_admin();
$admin = current_user();

if (is_post()) {
    $action = input('action', '');

    if ($action === 'update_plan_price') {
        $error = admin_update_plan_price($admin, 'premium', input('premium_price', ''));
        flash($error ? 'error' : 'success', $error ?: 'Valor premium atualizado.');
        redirect_to('admin-planos-funcoes');
    }

    if ($action === 'toggle_plan_feature') {
        $feature = input('feature', '');
        $plan = input('plano', '');
        $targetState = input('target_state', '0') === '1';
        $error = admin_update_plan_feature($admin, $plan, $feature, $targetState);
        flash($error ? 'error' : 'success', $error ?: 'Função atualizada.');
        redirect_to('admin-planos-funcoes');
    }

    if ($action === 'update_plan_limit') {
        $plan = input('plano', '');
        $error = admin_update_plan_limit($admin, $plan, 'links_com_acompanhamento', input('limit_value', ''));
        flash($error ? 'error' : 'success', $error ?: 'Limite atualizado.');
        redirect_to('admin-planos-funcoes');
    }
}

$messages = consume_flash();
$features = admin_plan_features();
$premiumPriceInput = admin_plan_price_formatted_input('premium');
$premiumPriceLabel = plan_price_display('premium');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funções de Planos - Admin</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main admin-main">
    <div class="container grid">
        <?php foreach ($messages as $message): ?>
            <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
        <?php endforeach; ?>

        <section class="panel links-panel">
            <div class="actions" style="margin-bottom: 12px;">
                <a class="button secondary" style="padding-left:18px;padding-right:18px;" href="index.php?page=admin">Voltar</a>
            </div>

            <h1>Funções por plano</h1>
            <p class="muted">Ative ou desative cada função para Free (grátis) e Premium.</p>

            <form method="post" class="inline-form" style="margin-bottom: 12px;">
                <input type="hidden" name="action" value="update_plan_price">
                <div>
                    <label>Valor premium (R$)</label>
                    <input type="text" name="premium_price" value="<?= e($premiumPriceInput) ?>" placeholder="0,00" required>
                </div>
                <div style="flex-basis:100%;"></div>
                <button type="submit" style="padding-left:18px;padding-right:18px;">Salvar valor premium</button>
                <span class="muted plan-feature-status">Atual: <?= e($premiumPriceLabel) ?></span>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Função</th>
                            <th>Free</th>
                            <th>Premium</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($features as $feature): ?>
                            <tr>
                                <td>
                                    <div class="plan-feature-name">
                                        <span><?= e($feature['label']) ?></span>
                                        <span class="muted code"><?= e($feature['feature']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($feature['is_limit'])): ?>
                                        <form method="post" class="plan-feature-form" style="display:block;">
                                            <input type="hidden" name="action" value="update_plan_limit">
                                            <input type="hidden" name="plano" value="gratis">
                                            <input type="number" name="limit_value" min="0" step="1" value="<?= e((string) $feature['gratis']) ?>" required style="width:100%;max-width:260px;margin-bottom:8px;">
                                            <button type="submit" style="padding-left:18px;padding-right:18px;display:block;">Salvar</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" class="inline-form plan-feature-form">
                                            <input type="hidden" name="action" value="toggle_plan_feature">
                                            <input type="hidden" name="feature" value="<?= e($feature['feature']) ?>">
                                            <input type="hidden" name="plano" value="gratis">
                                            <input type="hidden" name="target_state" value="<?= $feature['gratis'] ? '0' : '1' ?>">
                                            <button type="submit" class="<?= $feature['gratis'] ? 'secondary' : '' ?>" style="padding-left:18px;padding-right:18px;">
                                                <?= $feature['gratis'] ? 'Desativar' : 'Ativar' ?>
                                            </button>
                                            <span class="muted plan-feature-status"><?= $feature['gratis'] ? 'Ativo' : 'Inativo' ?></span>
                                        </form>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($feature['is_limit'])): ?>
                                        <form method="post" class="plan-feature-form" style="display:block;">
                                            <input type="hidden" name="action" value="update_plan_limit">
                                            <input type="hidden" name="plano" value="premium">
                                            <input type="number" name="limit_value" min="0" step="1" value="<?= e((string) $feature['premium']) ?>" required style="width:100%;max-width:260px;margin-bottom:8px;">
                                            <button type="submit" style="padding-left:18px;padding-right:18px;display:block;">Salvar</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" class="inline-form plan-feature-form">
                                            <input type="hidden" name="action" value="toggle_plan_feature">
                                            <input type="hidden" name="feature" value="<?= e($feature['feature']) ?>">
                                            <input type="hidden" name="plano" value="premium">
                                            <input type="hidden" name="target_state" value="<?= $feature['premium'] ? '0' : '1' ?>">
                                            <button type="submit" class="<?= $feature['premium'] ? 'secondary' : '' ?>" style="padding-left:18px;padding-right:18px;">
                                                <?= $feature['premium'] ? 'Desativar' : 'Ativar' ?>
                                            </button>
                                            <span class="muted plan-feature-status"><?= $feature['premium'] ? 'Ativo' : 'Inativo' ?></span>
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
</body>
</html>
