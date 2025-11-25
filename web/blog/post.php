<?php
$post = $_GET["post"] ?? "";

$arquivo = "posts/" . $post . ".php";

if (!file_exists($arquivo)) {
    http_response_code(404);
    echo "<h1>Artigo não encontrado</h1>";
    exit;
}

include $arquivo;
