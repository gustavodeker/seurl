<?php
include("config/auth.php");
$pais = $estado = $cidade = $ip = $so = $dispositivo = $navegador = "Desconhecido";
function coletaDados()
{
    global $pais;
    global $estado;
    global $cidade;
    global $ip;
    global $so;
    global $dispositivo;
    global $navegador;

    $ip = $_SERVER['REMOTE_ADDR'];

    $ip = $_SERVER['REMOTE_ADDR'];
    $geo = json_decode(file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,city,regionName"), true);

    if ($geo['status'] === 'success') {
        $pais = $geo['country'];
        $cidade = $geo['city'];
        $estado = $geo['regionName'];
    } else {
        $pais = $cidade = $estado = "Desconhecido";
    }

    // USER AGENT
    $ua = $_SERVER['HTTP_USER_AGENT'];

    // Navegador
    $navegador = 'Desconhecido';
    if (strpos($ua, 'Chrome') !== false && strpos($ua, 'Edg') === false) $navegador = 'Chrome';
    elseif (strpos($ua, 'Firefox') !== false) $navegador = 'Firefox';
    elseif (strpos($ua, 'Safari') !== false && strpos($ua, 'Chrome') === false) $navegador = 'Safari';
    elseif (strpos($ua, 'Edg') !== false) $navegador = 'Edge';
    elseif (strpos($ua, 'OPR') !== false) $navegador = 'Opera';

    // SO
    $so = 'Desconhecido';
    if (preg_match('/Windows/i', $ua)) $so = 'Windows';
    elseif (preg_match('/Android/i', $ua)) $so = 'Android';
    elseif (preg_match('/iPhone|iPad|iOS/i', $ua)) $so = 'iOS';
    elseif (preg_match('/Mac OS/i', $ua)) $so = 'Mac OS';
    elseif (preg_match('/Linux/i', $ua)) $so = 'Linux';

    // Dispositivo
    $dispositivo = 'Desktop';
    if (preg_match('/Mobile|Android|iPhone|IEMobile/i', $ua)) $dispositivo = 'Mobile';
    if (preg_match('/iPad|Tablet/i', $ua)) $dispositivo = 'Tablet';
}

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
} else {
    // Dados
    coletaDados();

    // Inserir no banco
    $insert = $pdo->prepare("INSERT INTO clicks VALUES (null, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $insert->execute(array($codigo, $ip, $pais, $estado, $cidade, $so, $dispositivo, $navegador));

    header("Location: " . $dados['urldestino']);
    exit;
}
