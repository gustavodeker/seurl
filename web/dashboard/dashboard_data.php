<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
header('Content-Type: application/json; charset=utf-8');
echo json_encode(dashboard_summary(current_user(), [
    'periodo' => query('periodo', ''),
    'categoria_id' => query('categoria_id', ''),
    'app' => query('app', ''),
    'pais' => query('pais', ''),
    'slug' => trim(query('slug', '')),
]), JSON_UNESCAPED_UNICODE);
