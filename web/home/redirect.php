<?php
include("config/auth.php");


$codigo = $_GET['c'] ?? null;

if (!$codigo) {
    http_response_code(404);
    echo "Código não encontrado.";
    exit;
}

$stmt = $pdo->prepare("SELECT urldestino FROM urls WHERE url = ?");
$stmt->execute([$codigo]);

$dados = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dados) {
    http_response_code(404);
    echo "URL inválida.";
    exit;
}

header("Location: " . $dados['urldestino']);
exit;