<?php
include __DIR__ . '/../../config/auth.php';
ensure_pagamentos_schema();
ensure_assinaturas_schema();

$usuario = current_user();
if (!$usuario) {
    redirect_to('login');
}

$planoAtual = current_plan($usuario);
if ($planoAtual !== 'premium') {
    flash('error', 'Você não possui plano premium ativo.');
    redirect_to('meu-plano');
}

if (!is_post()) {
    flash('error', 'Ação inválida.');
    redirect_to('meu-plano');
}

$assinatura = fetch_one('SELECT * FROM assinaturas WHERE usuario_id = ? AND status IN ("ativo", "pending", "autorizado", "active") ORDER BY id DESC LIMIT 1', [$usuario['id']]);

if ($assinatura) {
    $res = mp_api_request('PUT', '/preapproval/' . urlencode($assinatura['mp_preapproval_id']), ['status' => 'cancelled']);
    if ($res['success']) {
        execute_sql('UPDATE assinaturas SET status = "cancelada", data_fim = ?, atualizado_em = ? WHERE id = ?', [date('Y-m-d'), current_datetime(), $assinatura['id']]);
        log_action('cancelar_assinatura', 'assinaturas', $assinatura['id'], ['mp_preapproval_id' => $assinatura['mp_preapproval_id']], $usuario['id']);
        flash('success', 'Assinatura cancelada com sucesso. Seu acesso premium será mantido até o fim do período pago.');
    } else {
        log_action('cancelar_assinatura_erro', 'assinaturas', $assinatura['id'], ['mp_preapproval_id' => $assinatura['mp_preapproval_id'], 'motivo' => 'falha no mercadopago'], $usuario['id']);
        flash('error', 'Não foi possível cancelar a assinatura no Mercado Pago.');
    }
} else {
    log_action('cancelar_assinatura_erro', 'assinaturas', null, ['motivo' => 'assinatura nao encontrada'], $usuario['id']);
    flash('error', 'Assinatura não encontrada no Mercado Pago.');
}

redirect_to('meu-plano');