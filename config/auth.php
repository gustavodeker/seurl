<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3466347027463110"
     crossorigin="anonymous"></script>
</head>
<link rel="stylesheet" href="css/all.css">
<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');

/*R2ti*/
/*$servidor = "89.117.7.103";
$usuario = 'u429749241_teste';
$senha = '8038375Gg?';
$banco = 'u429749241_teste';*/

/*Infinity*/
$servidor = "191.252.38.111:3333";
$usuario = 'externo';
$senha = 'Sistema@123';
$banco = 'seurl';

try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    ///echo "Conectado";
} catch (PDOException $erro) {
    echo "Falha ao conectar." . $erro;
}
function gerarID()
{
    // Gera um UUID v4
    $id = sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
    return $id;
}
function gerarID10()
{
    $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    $id = '';
    for ($i = 0; $i < 10; $i++) {
        $id .= $chars[mt_rand(0, strlen($chars) - 1)];
    }
    return $id;
}

function logGeral($descr)
{
    global $pdo;
    $data = date('Y-m-d H:i:s');
    $id = gerarID10();
    $sql = $pdo->prepare("INSERT INTO logGeral VALUES (?, ?, ?)");
    $sql->execute(array($id, $descr, $data));
}

function logLeilao($leilao_id, $descr)
{
    global $pdo;
    $data = date('Y-m-d H:i:s');
    $id = gerarID10();
    $sql = $pdo->prepare("INSERT INTO logLeilao VALUES (?, ?, ?, ?)");
    $sql->execute(array($id, $leilao_id, $descr, $data));
}

function cadastro()
{
    global $pdo;
    //Receber e limpar dados do post
    $nome = limpaPost($_POST['nome']);
    $classe = limpaPost($_POST['classe']);
    $discord = limpaPost(strtolower($_POST['discord']));
    $usuario = limpaPost(strtolower($_POST['usuario']));
    $senha = limpaPost($_POST['senha']);
    $senha_cript = password_hash($senha, PASSWORD_ARGON2ID);

    //Verificação individual de campos
    // Nome
    if (!preg_match('/^[\p{L}\p{N}\s]+$/u', $nome)) {
        $_SESSION['mensagemerro'] = "Apenas letras, números e espaços são permitidos.";
    }
    //Classe
    if (!preg_match('/^[A-Za-z\s]+$/', $classe)) {
        $_SESSION['mensagemerro'] = "Apenas letras e espaços são permitidos.";
    }
    //Usuario
    if (!preg_match('/^[A-Za-z0-9.]+$/', $usuario)) {
        $_SESSION['mensagemerro'] = "Apenas letras, números e pontos são permitidos.";
    }
    //Senha
    if (strlen($senha) < 6) {
        $_SESSION['mensagemerro'] = "Senha devo ter 6 caracteres ou mais!";
    }

    if (!isset($_SESSION['mensagemerro'])) {
        $pdo->beginTransaction();
        try {
            //Verificar se o usuário já está cadastrado
            $sql = $pdo->prepare("SELECT * FROM usuario WHERE nome=? or usuario=? or discord=?");
            $sql->execute(array($nome, $usuario, $discord));
            $user = $sql->fetch();

            if ($user) {
                $_SESSION['mensagemerro'] = "Usuário, nome ou discord já cadastrados!";
            }

            if (!isset($_SESSION['mensagemerro'])) {
                $id = gerarID();
                $nivel = 'user';
                $estado = 'pendente';

                $sql = $pdo->prepare("INSERT INTO usuario VALUES (?,null,?,?,?,?,?,?,null,?,0,0,0)"); //pontos zerados
                $sql->execute(array($id, $nome, $classe, $discord, $usuario, $senha_cript, $nivel, $estado));
                $_SESSION['mensagem'] = "Cadastrado com sucesso, aguarde ativação do acesso pela liderança !";

                //Log
                logGeral("Cadastro do usuário $usuario");
            }

            //Commit
            $pdo->commit();
        } catch (PDOException $erro) {
            // Rollback em caso de erro
            $pdo->rollBack();
            $_SESSION['mensagemerro'] = "[04] Erro no sistema: " . $erro->getMessage();
        }
    }
}

function verificaLogin()
{
    global $pdo;
    //Receber os dados vindos do post e limpa
    $name = limpaPost(strtolower($_POST['usuario']));
    $senha = limpaPost($_POST['senha']);

    // Iniciar a transação
    $pdo->beginTransaction();

    try {
        //Verificar se existe o usuário no banco
        $sql = $pdo->prepare("SELECT * FROM usuario WHERE usuario =? LIMIT 1");
        $sql->execute(array($name));
        $usuario = $sql->fetch(PDO::FETCH_ASSOC); //Para vir como matriz associativa, como tabela

        // Se não retornou resultado
        if (!$usuario && !is_array($usuario)) {
            $_SESSION['mensagemerro'] = "[01] Dados incorretos, tente novamente!";
        }

        // Se aconsulta deu resultado (Encontrou usuário), pega senha e estado para mais verificações
        if ($usuario && is_array($usuario)) {
            $senha_banco = $usuario['senha'];
            $estado = $usuario['estado'];
        }

        // Se senha incorreta
        if (!password_verify($senha, $senha_banco)) {
            $_SESSION['mensagemerro'] = "[02] Dados incorretos, tente novamente!";
        }

        // Se não ativo
        if ($estado == 'pendente') {
            $_SESSION['mensagemerro'] = "[03] Aguarde a ativação do usuário!";
        }

        // Se não houver nenhum erro
        if (!isset($_SESSION['mensagemerro'])) {
            //Criar um token
            $token = sha1(uniqid() . date('d-m-Y-H-i-s'));

            //Atualizar o token deste usuario no banco
            $sql = $pdo->prepare("UPDATE usuario SET token=? WHERE usuario=?");
            $sql->execute(array($token, $name));

            //Armazenar este token na sessão
            $_SESSION['TOKEN'] = $token;

            //Log
            $usr = $usuario['nome'];
            logGeral("Login de $usr");

            //Redirecionamento
            header('location: index.php?page=home');
        }

        //Commit
        $pdo->commit();
    } catch (PDOException $erro) {
        // Rollback em caso de erro
        $pdo->rollBack();
        $_SESSION['mensagemerro'] = "[04] Erro no sistema: " . $erro->getMessage();
    }
}

function limpaPost($dados)
{
    $dados = trim($dados);
    $dados = stripslashes($dados);
    $dados = htmlspecialchars($dados);
    return $dados;
}

function auth($tokenSessao)
{
    global $pdo;
    try {
        $sql = $pdo->prepare("SELECT * FROM usuario WHERE token=? LIMIT 1");
        $sql->execute(array($tokenSessao));
        $usuario = $sql->fetch(PDO::FETCH_ASSOC);
        //Se não encontrar o usuario
        if (!$usuario) {
            return false;
        } else {
            return $usuario;
        }
    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[05] Erro no sistema: " . $erro->getMessage();
    }
}

function sessionVerif()
{
    global $usuario;
    try {
        $usuario = auth($_SESSION['TOKEN']);
        if (!$usuario) {
            header('location: index.php?page=login');
        } else {
            $estado = $usuario['estado'];
            if ($estado != 'ativo') {
                header('location: index.php?page=login');
            }
        }
    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[06] Erro no sistema: " . $erro->getMessage();
    }
}

function sessionVerifAdmin()
{
    global $usuario;
    try {
        $usuario = auth($_SESSION['TOKEN']);
        if ($usuario['nivel'] != "admin") {
            header('location: index.php?page=login');
        }
    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[07] Erro no sistema: " . $erro->getMessage();
    }
}

function atualizaPontos()
{
    global $pdo;
    global $usuario;
    $usuario = auth($_SESSION['TOKEN']);

    try {
        $sqlu = $pdo->prepare("SELECT id, nome, pontos FROM usuario");
        $sqlu->execute();

        while ($rowu = $sqlu->fetch(PDO::FETCH_ASSOC)) {
            $nome = $rowu['nome']; /* Cada um dos usuários */

            /* Buscando cada usuário em todos os leilões que não estão concluídos */
            /* Se tiver ganhando algum leilao */
            $sql = $pdo->prepare("SELECT * FROM leilao WHERE estado != 'concluido' AND licitante =?");
            $sql->execute(array($nome));

            $pontos_usuario = $rowu['pontos'];
            $pontosblock = 0;
            $id_usuario = $rowu['id'];

            while ($rowl = $sql->fetch(PDO::FETCH_ASSOC)) {
                $bid = $rowl['bid'];
                $pontosblock = $pontosblock + $bid;
            }

            $pontosdisp = $pontos_usuario - $pontosblock;

            $sqlup = $pdo->prepare("UPDATE usuario SET pontos_blocked=?, pontos_dispo=? WHERE id =?");
            $sqlup->execute(array($pontosblock, $pontosdisp, $id_usuario));

            //Listando pontos atualizados
            $sqlatt = $pdo->prepare("SELECT * FROM usuario WHERE id=?");
            $sqlatt->execute(array($usuario['id']));
            $rowatt = $sqlatt->fetch();
        }
    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[08] Erro no sistema: " . $erro->getMessage();
    }
}

function debitaPontos()
{
    global $pdo;
    global $usuario;
    $usuario = auth($_SESSION['TOKEN']);

    try {
        $sqll = $pdo->prepare("SELECT * FROM leilao WHERE estado = 'concluido' AND ganhador is null");
        $sqll->execute();

        while ($rowl = $sqll->fetch(PDO::FETCH_ASSOC)) {
            $idleilao = $rowl['id'];
            $licitante = $rowl['licitante'];
            $bidganhador = $rowl['bid'];

            if ($bidganhador == 0) {
                $sqlzero = $pdo->prepare("UPDATE leilao SET licitante = '-', ganhador = '-' WHERE id =?");
                $sqlzero->execute(array($idleilao));
                logLeilao($idleilao, "Leilão concluído sem ganhador");
            } else {
                $sqlzero = $pdo->prepare("UPDATE leilao SET ganhador =? WHERE id =?");
                $sqlzero->execute(array($licitante, $idleilao));

                $sqls = $pdo->prepare("SELECT pontos FROM usuario WHERE nome =?");
                $sqls->execute(array($licitante));
                $rows = $sqls->fetch();

                $pontosatuais = $rows['pontos'];
                $pontosdebitados = $pontosatuais - $bidganhador;

                $uppontos = $pdo->prepare("UPDATE usuario SET pontos =? WHERE nome=?");
                $uppontos->execute(array($pontosdebitados, $licitante));

                logLeilao($idleilao, "Leilão concluído - Ganhador: $licitante, Antes: $pontosatuais, Bid: $bidganhador, Depois: $pontosdebitados");
            }
        }

    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[08] Erro no sistema: " . $erro->getMessage();
    }
}

function atualizaEstado()
{
    global $pdo;
    global $usuario;

    try {
        $usuario = auth($_SESSION['TOKEN']);
        $sql = $pdo->prepare("SELECT * FROM leilao WHERE estado != 'concluido'");
        $sql->execute();
        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            $datai = $row['dataini'];
            $dataf = $row['datafim'];
            $dataatual = date("Y-m-d H:i:s");
            $state = $row['estado'];
            $ganhador = $row['ganhador'];

            $id = $row['id'];

            if ($dataatual < $datai) {
                $estado = 'programado';
            } elseif ($dataatual > $datai && $dataatual < $dataf && $state != 'andamento') {
                $estado = 'andamento';
                $updatesql = $pdo->prepare("UPDATE leilao SET estado =? WHERE id=?"); //sql tem que ser com nome diferente para não dar conflito, porque é em loop
                $updatesql->execute(array($estado, $id));
                atualizaPontos();
                logLeilao($id, "Leilão em andamento");
            } elseif ($dataatual >= $dataf && $state != 'concluido') {
                $estado = 'concluido';
                if ($ganhador == null) {
                    $updatesql = $pdo->prepare("UPDATE leilao SET estado =? WHERE id=?"); //sql tem que ser com nome diferente para não dar conflito, porque é em loop
                    $updatesql->execute(array($estado, $id));
                    /*atualizaPontos();*/
                    debitaPontos();
                }
            }
        }
    } catch (PDOException $erro) {
        $_SESSION['mensagemerro'] = "[09] Erro no sistema: " . $erro;
    }
}


// INICIO --- Notificações //
function notyfOK() //NOTIFICAÇÃO OK
{
    if (isset($_SESSION['mensagem'])) {
        $mensagem = $_SESSION['mensagem'];
?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
        <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
        <script type="text/javascript">
            var mensagem = <?php echo json_encode($mensagem); ?>;
            var notyf = new Notyf();
            notyf.success(mensagem);
            <?php unset($_SESSION['mensagem']); ?>
        </script>
    <?php }
}
register_shutdown_function('notyfOK'); // Realizar a verificação após o carregamento de tudo

function notyfERRO() //NOTIFICAÇÃO ERRO
{
    if (isset($_SESSION['mensagemerro'])) {
        $mensagemerro = $_SESSION['mensagemerro'];
    ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
        <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
        <style>
            /* Remove o ícone de erro padrão */
            .notyf__icon {
                display: none !important;
            }

            /* Mover o botão de fechar para a esquerda */
            .notyf__dismiss {
                left: 0px !important;
                right: auto !important;
            }

            /* Ajustar o padding da mensagem para compensar o botão de fechar */
            .notyf__message {
                padding-left: 50px !important;
                /* Evita sobreposição */
            }
        </style>
        <script type="text/javascript">
            var mensagemerro = <?php echo json_encode($mensagemerro); ?>;
            var notyf = new Notyf({
                duration: 5000, //Tempo de duração
                dismissible: true, //Permite clicar pra fechar logo
            });
            notyf.error(mensagemerro);
            <?php unset($_SESSION['mensagemerro']); ?>
        </script>
<?php }
}
register_shutdown_function('notyfERRO'); // Realizar a verificação após o carregamento de tudo
// FIM --- Notificações //