<?php
include __DIR__ . '/../../config/auth.php';
require_auth();
$usuario = current_user();
$rows = export_clicks_csv($usuario, [
    'periodo' => query('periodo', ''),
    'categoria_id' => query('categoria_id', ''),
    'app' => query('app', ''),
    'pais' => query('pais', ''),
    'slug' => query('slug', ''),
]);

$slug = query('slug', '');
$periodo = query('periodo', 'geral');
$filename = 'metricas-' . ($slug ? $slug . '-' : '') . $periodo . '-' . date('Ymd') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);
$output = fopen('php://output', 'w');
fputcsv($output, ['url', 'destino', 'ip', 'pais', 'estado', 'cidade', 'so', 'dispositivo', 'navegador', 'referer', 'user_agent', 'utm_source', 'origem_app', 'categoria_id', 'usuario_id', 'click_at'], ';');
foreach ($rows as $row) {
    fputcsv($output, $row, ';');
}
fclose($output);
exit;
