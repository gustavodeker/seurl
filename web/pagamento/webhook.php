<?php
if (!defined('CSRF_WHITELISTED')) {
    define('CSRF_WHITELISTED', true);
}
include __DIR__ . '/../../config/auth.php';

http_response_code(200);
header('Content-Type: application/json; charset=utf-8');

$rawBody = file_get_contents('php://input');
$body = json_decode($rawBody, true);

if (!is_array($body)) {
    echo json_encode(['status' => 'ignored', 'motivo' => 'body inválido']);
    exit;
}

$xSignature = isset($_SERVER['HTTP_X_SIGNATURE']) ? (string) $_SERVER['HTTP_X_SIGNATURE'] : '';
$xRequestId = isset($_SERVER['HTTP_X_REQUEST_ID']) ? (string) $_SERVER['HTTP_X_REQUEST_ID'] : '';

$queryParams = $_GET;

if (!mp_webhook_signature_valid($xSignature, $xRequestId, $queryParams)) {
    log_action('mp_webhook_invalido', 'webhook', null, ['ip' => client_ip(), 'body' => $body]);
    http_response_code(401);
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

$resultado = processar_webhook_mp($body);

log_action('mp_webhook', 'webhook', null, ['resultado' => $resultado]);

echo json_encode($resultado);
exit;