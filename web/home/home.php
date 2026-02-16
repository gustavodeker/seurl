<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>Seurl - Encurtador de URL grátis, rápido e fácil | Short URL</title>
    <meta name="description" content="Use o Seurl para encurtar links longos gratuitamente. Gere URLs curtas, estáveis e rápidas, perfeitas para redes sociais, marketing digital e compartilhamento seguro.">

    <link rel="stylesheet" href="web/home/home.css">
    <link rel="stylesheet" href="web/home/css.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3466347027463110"
        crossorigin="anonymous"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="encurtador de url, encurtar link, url curta, criar link curto, short url, encurtador grátis, reduzir link, link curto">
    <meta property="og:title" content="Seurl - Encurtador de URL grátis e rápido">
    <meta property="og:description" content="Transforme links longos em URLs curtas com um clique. Simples, rápido e gratuito.">
    <meta property="og:url" content="https://seurl.com.br">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://seurl.com.br/img/preview.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Seurl - Encurtador de URL rápido e gratuito">
    <meta name="twitter:description" content="Crie links curtos com facilidade. Ideal para redes sociais e marketing.">
    <meta name="twitter:image" content="https://seurl.com.br/img/preview.png">
    <link rel="canonical" href="https://seurl.com.br/">
</head>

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

function contagemUrl()
{
    global $pdo;
    $sql = $pdo->prepare("SELECT COUNT(url) AS url FROM urls");
    $sql->execute();
    $cont = $sql->fetch(PDO::FETCH_ASSOC);
    echo $cont['url'];
}

function contagemClick()
{
    global $pdo;
    $sql = $pdo->prepare("SELECT COUNT(url) AS url FROM clicks");
    $sql->execute();
    $countClick = $sql->fetch(PDO::FETCH_ASSOC);
    echo $countClick['url'];
}

function verificaBan($url){
    global $pdo;
    $ip = $_SERVER['REMOTE_ADDR'];
    $sql = $pdo->prepare("SELECT ip FROM ban_ip WHERE ip = ?");
    $sql->execute(array($ip));

    if($sql->rowCount() > 0){
        $_SESSION['mensagemerro'] = "IP Banido!";
    }

    $sql = $pdo->prepare("SELECT urldestino FROM ban_urldestino WHERE ? LIKE CONCAT('%', urldestino, '%');");
    $sql->execute(array($url));

    if($sql->rowCount() > 0){
        $row = $sql->fetch(PDO::FETCH_ASSOC);
        $_SESSION['mensagemerro'] = "Domínio ou termo banido:". $row['urldestino'];
    }

}

if (isset($_POST['url'])) {
    $url = trim($_POST['url']);

    //Verificar se é uma url válida
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $_SESSION['mensagemerro'] = "URL inválida.";
    }
    
    verificaBan($url);
    coletaDados();
    //Verificando país
    if ($pais != 'Brazil'){
        $_SESSION['mensagemerro'] = "Região não permitida.";
    }

    if(!isset($_SESSION['mensagemerro']))
    {
        // Gerar código único
        do {
            $codigo = gerarCodigo();
            $consulta = $pdo->prepare("SELECT url FROM urls WHERE url = ?");
            $consulta->execute([$codigo]);
        } while ($consulta->rowCount() > 0);

        // Dados
        $tipo = $nome = $categoria = "Anônimo";
        $usuario = 0;

        // Inserir no banco
        $insert = $pdo->prepare("INSERT INTO urls VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $insert->execute(array($codigo, $url, $tipo, $usuario, $nome, $ip, $categoria, $pais, $estado, $cidade, $so, $dispositivo, $navegador));

        // URL encurtada final
        $linkGerado = "https://seurl.com.br" . rtrim(dirname($_SERVER['PHP_SELF']), "/\\") . "/" . $codigo;
    }
}

$h1 = "Seurl"
?>

<body>
    <?php include("web/header.php"); ?>

    <main>
        <section id="section-titulo">
            <h1>Encurtador de URL Seurl</h1>
            <h2>Encurte links longos gratuitamente e transforme URLs extensas em versões curtas, rápidas e simples de compartilhar.</h2>
        </section>

        <section id="section-encurtador">
            <form method="POST">
                <input type="text" name="url" placeholder="Digite ou cole a URL para encurtar" required>
                <button type="submit">Encurtar</button>
            </form>

            <div id="url-curta">
                <?php if ($linkGerado): ?>
                    <p>Sua URL curta: <a href="<?= $linkGerado ?>" target="_blank"><?= $linkGerado ?></a></p>
                <?php endif; ?>
            </div>
        </section>

        <section id="section-seurl">
            <div class="div-canvas">
                <p>Clicks: <b id="total_clicks"></b></p>
                <canvas id="seurl_cc7" height="300"></canvas>
            </div>

            <div class="div-canvas">
                <p>Clicks/País:</p>
                <canvas id="seurl_cp"></canvas>
            </div>

            <div class="div-canvas">
                <p>Encurtamentos: <b id="total_encurt"></b></p>
                <canvas id="seurl_e7" height="300"></canvas>
            </div>

            <div class="div-canvas">
                <p>Encurtamentos/País:</p>
                <canvas id="seurl_ep"></canvas>
            </div>
        </section>

        <section id="section-informativo">
            <!--
            <div id="div-contagem">
                <div id="div-contagem-title">
                    <p>Urls encurtadas</p>
                    <p>Clicks: </p>
                </div>
                <div id="div-contagem-num">
                    <p><?php /* contagemUrl(); */?></p>
                    <p><?php /* contagemClick(); */?></p>
                </div>
            </div>
                -->
            <div id="div-texto">

                <h3>O que é um encurtador de URL?</h3>
                <p>Um encurtador de URL é uma ferramenta que converte links longos em versões menores e mais simples.
                    Isso facilita o compartilhamento em redes sociais, campanhas de marketing, QR Codes ou qualquer situação em que a praticidade seja importante.</p>

                <h3>Por que usar o Seurl para encurtar links?</h3>
                <p>O Seurl foi desenvolvido para oferecer velocidade, estabilidade e simplicidade. Nossos links curtos são ideais para quem precisa compartilhar URLs rapidamente e com segurança, seja em perfis pessoais, páginas corporativas ou anúncios.</p>

                <h3>Vantagens de usar um link curto</h3>
                <p>Links curtos tornam o conteúdo mais limpo visualmente, ajudam a aumentar a taxa de cliques (CTR) e deixam qualquer publicação mais profissional. Além disso, são perfeitos para otimizar espaço em redes como Instagram, TikTok ou WhatsApp.</p>

                <h3>O Seurl é seguro?</h3>
                <p>Sim. O Seurl mantém o destino original do link de forma íntegra, garantindo redirecionamento seguro, sem alteração de conteúdo ou riscos ao usuário final.</p>

                <h3>Como funciona o encurtamento?</h3>
                <p>Para encurtar um link, basta colar a URL no campo acima, clicar em “Encurtar” e pronto: sua URL curta é gerada instantaneamente e pode ser compartilhada onde quiser.</p>

                <h3>Quando usar URLs curtas?</h3>
                <p>Você pode usar URLs curtas em campanhas digitais, descrições de vídeos, e-mails, envio por WhatsApp, publicações em redes sociais, cartões de visita, formulários, QR Codes e muito mais.</p>

            </div>
        </section>
    </main>
</body>

</html>

<script>
Chart.register(ChartDataLabels);

const chart_cc7 = new Chart(document.getElementById('seurl_cc7'), {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'Cliques',
            data: [],
            fill: true,
            backgroundColor: 'rgba(54, 235, 84, 0.8)',
            borderColor: 'gray',
            borderWidth: 1,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            datalabels: {
                color: '#fff',
                anchor: 'end',
                align: 'top',
                font: {
                    weight: 'bold',
                    size: 12
                },
                textStrokeColor: '#000',
                textStrokeWidth: 3,
                formatter: (value) => value
            }
        },
        animations: {
            tension: {
                duration: 1000,
                easing: 'linear',
                from: 0.3,
                to: 0,
                loop: true
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                }
            },
            y: {
                grid: {
                    display: false
                }
            }
        }
    }
});

const chart_cp = new Chart(document.getElementById('seurl_cp'), {
    type: 'doughnut',
    data: {
        labels: [],
        datasets: [{
            data: [],
            backgroundColor: ['red','green','#FFCE56','#4BC0C0', '#FF6384', '#0795f3'],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(ctx_cp) {
                        return `${ctx_cp.label}: ${ctx_cp.raw}`;
                    }
                }
            },
            datalabels: {
                color: '#fff',
                textStrokeColor: '#000',
                textStrokeWidth: 3,
                font: {
                    weight: 'bold',
                    size: 14
                },
                formatter: function(valor) {
                    return valor;
                }
            }
        }
    }
});

const chart_e7 = new Chart(document.getElementById('seurl_e7'), {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Encurtamentos',
            data: [],
            backgroundColor: 'rgba(54, 163, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            datalabels: {
                color: '#fff',
                anchor: 'end',
                align: 'top',
                font: {
                    weight: 'bold',
                    size: 12
                },
                textStrokeColor: '#000',
                textStrokeWidth: 3,
                formatter: (value) => value
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                }
            },
            y: {
                grid: {
                    display: false
                }
            }
        }
    }
});

const chart_ep = new Chart(document.getElementById('seurl_ep'), {
    type: 'pie',
    data: {
        labels: [],
        datasets: [{
            data: [],
            backgroundColor: ['green', '#f7764f', '#36A2EB','#FFCE56','#4BC0C0', '#ad56ff'],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(ctx_ep) {
                        return `${ctx_ep.label}: ${ctx_ep.raw}`;
                    }
                }
            },
            datalabels: {
                color: '#fff',
                textStrokeColor: '#000',
                textStrokeWidth: 3,
                font: {
                    weight: 'bold',
                    size: 14
                },
                formatter: function(valor) {
                    return valor;
                }
            }
        }
    }
});

async function atualizarGraficos() {
    const res = await fetch('web/home/charts_data.php');
    if (!res.ok) return;

    const dados = await res.json();

    document.getElementById('total_clicks').innerText = dados.total_clicks;
    
    document.getElementById('total_encurt').innerText = dados.total_encurt;

    chart_cc7.data.labels = dados.cc7.datas;
    chart_cc7.data.datasets[0].data = dados.cc7.contagens;
    chart_cc7.update();

    chart_cp.data.labels = dados.cp.paises;
    chart_cp.data.datasets[0].data = dados.cp.contagens;
    chart_cp.update();

    chart_e7.data.labels = dados.e7.datas;
    chart_e7.data.datasets[0].data = dados.e7.contagens;
    chart_e7.update();

    chart_ep.data.labels = dados.ep.paises;
    chart_ep.data.datasets[0].data = dados.ep.contagens;
    chart_ep.update();
}

atualizarGraficos();
setInterval(atualizarGraficos, 5000);
</script>