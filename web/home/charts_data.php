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

echo json_encode([
    'cc7' => public_series('clicks', 'click_at'),
    'e7' => public_series('urls', 'created_at'),
], JSON_UNESCAPED_UNICODE);
