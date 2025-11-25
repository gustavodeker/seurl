<?php
$post = $_GET["post"] ?? "";

// Caminho absoluto para garantir que sempre funciona
$arquivo = __DIR__ . "/posts/" . $post . ".php";

if (!file_exists($arquivo)) {
    http_response_code(404);
    echo "<h1>Artigo não encontrado</h1>";
    var_dump($_GET);
    exit;
}

include $arquivo;