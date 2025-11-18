<?php
include("auth.php"); // aqui fica seu PDO
$linkGerado = null;
$base62 = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

function gerarCodigo($tamanho = 6) {
    global $base62;
    $max = strlen($base62) - 1;
    $codigo = '';

    for ($i = 0; $i < $tamanho; $i++) {
        $codigo .= $base62[rand(0, $max)];
    }

    return $codigo;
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
            $consulta = $pdo->prepare("SELECT url FROM urlanonima WHERE url = ?");
            $consulta->execute([$codigo]);
        } while ($consulta->rowCount() > 0);

        // Inserir no banco
        $insert = $pdo->prepare("INSERT INTO urlanonima (url, urldestino, created_at) VALUES (?, ?, NOW())");
        $insert->execute([$codigo, $url]);

        // URL encurtada final
        $linkGerado = "http://localhost" . rtrim(dirname($_SERVER['PHP_SELF']), "/\\") . "/" . $codigo;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Encurtador com MariaDB</title>
</head>
<body>

<h2>Encurtar URL</h2>

<form method="POST">
    <input type="text" name="url" placeholder="Digite a URL" style="width:300px" required>
    <button type="submit">Encurtar</button>
</form>

<?php if ($linkGerado): ?>
    <p>Sua URL curta:</p>
    <a href="<?= $linkGerado ?>" target="_blank"><?= $linkGerado ?></a>
<?php endif; ?>

</body>
</html>
