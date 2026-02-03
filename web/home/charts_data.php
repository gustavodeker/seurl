<?php
include(__DIR__ . "/../../config/auth.php");
header('Content-Type: application/json');

/* Contagem clicks 7 dias */
function seurl_cc7() {
    global $pdo;
    $sql = $pdo->prepare("SELECT DATE(click_at) as data, COUNT(*) as contagem FROM clicks GROUP BY DATE(click_at) ORDER BY data DESC LIMIT 7");
    $sql->execute();

    $datas = [];
    $contagens = [];

    while($row = $sql->fetch(PDO::FETCH_ASSOC)){
        /*Formatando a data*/
        $dataFormatada = DateTime::createFromFormat('Y-m-d', $row['data'])->format('d/m');

        $datas[] = $dataFormatada;
        $contagens[] = (int)$row['contagem'];
    }

    return [
        'datas' => array_reverse($datas),
        'contagens' => array_reverse($contagens)
    ];
}
$sql = $pdo->query("SELECT COUNT(*) FROM clicks");
$dados['total_clicks'] = (int) $sql->fetchColumn();

/* Contagem por pais */
function seurl_cp() {
    global $pdo;
    $sql = $pdo->prepare("SELECT pais, COUNT(*) as contagem FROM clicks GROUP BY pais ORDER BY contagem DESC LIMIT 5");
    $sql->execute();

    $sqlTotal = $pdo->prepare("SELECT COUNT(*) as total FROM clicks");
    $sqlTotal->execute();
    $total = (int)$sqlTotal->fetchColumn();

    $paises = [];
    $contagens = [];
    $somaTop3 = 0;

    while($row = $sql->fetch(PDO::FETCH_ASSOC)){
        $paises[] = $row['pais'];
        $contagens[] = (int)$row['contagem'];
        $somaTop3 += (int)$row['contagem'];
    }

    $outros = $total - $somaTop3;
    if ($outros > 0) {
        $paises[] = 'Outros';
        $contagens[] = $outros;
    }

    return [
        'paises' => $paises,
        'contagens' => $contagens
    ];
}

/* Contagem encurtamentos 7 dias */
function seurl_e7(){
    global $pdo;
    $sql = $pdo->prepare("SELECT DATE(created_at) as data, COUNT(*) as contagem FROM urls GROUP BY DATE(created_at) ORDER BY data DESC LIMIT 7");
    $sql->execute();

    $datas = [];
    $contagens = [];

    while($row = $sql->fetch(PDO::FETCH_ASSOC)){
        $dataFormatada = DateTime::createFromFormat('Y-m-d', $row['data'])->format('d/m');

        $datas[] = $dataFormatada;
        $contagens[] = (int)$row['contagem'];
    }

    return [
        'datas' => array_reverse($datas),
        'contagens' => array_reverse($contagens)
    ];
}
$sql = $pdo->query("SELECT COUNT(*) FROM urls");
$dados['total_encurt'] = (int) $sql->fetchColumn();

/* Encurtamentos por pais */
function seurl_ep() {
    global $pdo;
    $sql = $pdo->prepare("SELECT pais, COUNT(*) as contagem FROM urls GROUP BY pais ORDER BY contagem DESC LIMIT 5");
    $sql->execute();

    $sqlTotal = $pdo->prepare("SELECT COUNT(*) as total FROM urls");
    $sqlTotal->execute();
    $total = (int)$sqlTotal->fetchColumn();

    $paises = [];
    $contagens = [];
    $somaTop3 = 0;

    while($row = $sql->fetch(PDO::FETCH_ASSOC)){
        $paises[] = $row['pais'];
        $contagens[] = (int)$row['contagem'];
        $somaTop3 += (int)$row['contagem'];
    }

    $outros = $total - $somaTop3;
    if ($outros > 0) {
        $paises[] = 'Outros';
        $contagens[] = $outros;
    }

    return [
        'paises' => $paises,
        'contagens' => $contagens
    ];
}

echo json_encode([
    'total_clicks' => $dados['total_clicks'],
    'total_encurt' => $dados['total_encurt'],
    'cc7' => seurl_cc7(),
    'cp'  => seurl_cp(),
    'e7'  => seurl_e7(),
    'ep'  => seurl_ep()
]);