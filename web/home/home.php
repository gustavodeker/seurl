<?php
include("config/auth.php"); // aqui fica seu PDO
$linkGerado = null;
$base62 = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
$pais = $estado = $cidade = $ip = $so = $dispositivo = $navegador = "Desconhecido";
function gerarCodigo($tamanho = 6)
{
    global $base62;
    $max = strlen($base62) - 1;
    $codigo = '';

    for ($i = 0; $i < $tamanho; $i++) {
        $codigo .= $base62[rand(0, $max)];
    }

    return $codigo;
}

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

if (isset($_POST['url'])) {
    $url = trim($_POST['url']);

    //Verificar se é uma url válida
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $_SESSION['mensagemerro'] = "URL inválida.";
    } else {
        // Gerar código único
        do {
            $codigo = gerarCodigo();
            $consulta = $pdo->prepare("SELECT url FROM urls WHERE url = ?");
            $consulta->execute([$codigo]);
        } while ($consulta->rowCount() > 0);

        // Dados
        coletaDados();
        $tipo = $nome = $categoria = "Anônimo";
        $usuario = 0;

        // Inserir no banco
        $insert = $pdo->prepare("INSERT INTO urls VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $insert->execute(array($codigo, $url, $tipo, $usuario, $nome, $categoria, $pais, $estado, $cidade, $so, $dispositivo, $navegador));

        // URL encurtada final
        $linkGerado = "https://seurl.com.br" . rtrim(dirname($_SERVER['PHP_SELF']), "/\\") . "/" . $codigo;
    }
}

$h1 = "Seurl"
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="web/home/home.css">
    <title>Seurl - Seu encurtador de URLS grátis</title>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3466347027463110"
        crossorigin="anonymous"></script>
</head>

<body>
    <?php include("web/header.php"); ?>
    <main>
        <section id="section-titulo">
            <h1>Encurte Seurl</h1>
            <h2>Transforme links longos em links curtos e fáceis de compartilhar com seu melhor encurtador de url disponível</h2>
        </section>

        <section id="section-encurtador">
            <form method="POST">
                <input type="text" name="url" placeholder="Digite ou cole a URL para encurtar" required>
                <button type="submit">Encurtar</button>
            </form>

            <div id="url-curta">
                <?php if ($linkGerado): ?>
                    <p>Sua URL curta: <a href="<?= $linkGerado ?>" target="_blank"><?= $linkGerado ?></a></p>
                    
            </div>

        <?php endif; ?>
        </section>

        <section id="section-informativo">

        </section>



    </main>


</body>

</html>