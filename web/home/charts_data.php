<?php
include __DIR__ . '/../../config/auth.php';
header('Content-Type: application/json; charset=utf-8');

function public_series($table, $dateColumn)
{
    $rows = fetch_all("SELECT DATE({$dateColumn}) AS dia, COUNT(*) AS total FROM {$table} GROUP BY DATE({$dateColumn}) ORDER BY dia DESC LIMIT 7");
    $rows = array_reverse($rows);
    $labels = [];
    $values = [];
    foreach ($rows as $row) {
        $labels[] = date('d/m', strtotime($row['dia']));
        $values[] = (int) $row['total'];
    }
    return ['datas' => $labels, 'contagens' => $values];
}

function public_total($table)
{
    $row = fetch_one("SELECT COUNT(*) AS total FROM {$table}");
    return (int) ($row['total'] ?? 0);
}

function public_city_top5($table)
{
    $rows = fetch_all(
        "SELECT cidade, COUNT(*) AS total
         FROM {$table}
         WHERE cidade IS NOT NULL AND cidade <> ''
         GROUP BY cidade
         ORDER BY total DESC
         LIMIT 5"
    );

    $labels = [];
    $values = [];
    foreach ($rows as $row) {
        $labels[] = (string) $row['cidade'];
        $values[] = (int) $row['total'];
    }

    return ['labels' => $labels, 'valores' => $values];
}

echo json_encode([
    'total_clicks' => public_total('clicks'),
    'total_links' => public_total('urls'),
    'cc7' => public_series('clicks', 'click_at'),
    'e7' => public_series('urls', 'created_at'),
    'cidades_clicks_top5' => public_city_top5('clicks'),
    'cidades_links_top5' => public_city_top5('urls'),
], JSON_UNESCAPED_UNICODE);
