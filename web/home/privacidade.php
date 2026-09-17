<?php
include __DIR__ . '/../../config/auth.php';

$privacidadeTitle = 'Política de Privacidade – Seurl';
$privacidadeDescription = 'Política de privacidade do Seurl: quais dados coletamos, como usamos e como você pode controlá-los.';
$privacidadeCanonical = app_url('index.php?page=privacidade');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($privacidadeTitle) ?></title>
    <meta name="description" content="<?= e($privacidadeDescription) ?>">
    <link rel="canonical" href="<?= e($privacidadeCanonical) ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Seurl">
    <meta property="og:title" content="<?= e($privacidadeTitle) ?>">
    <meta property="og:description" content="<?= e($privacidadeDescription) ?>">
    <meta property="og:url" content="<?= e($privacidadeCanonical) ?>">
    <meta name="twitter:card" content="summary_large_image">
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel">
            <h1>Política de Privacidade</h1>
            <p>Última atualização: setembro de 2026.</p>

            <h2>1. Quem somos</h2>
            <p>O Seurl é um serviço de encurtamento de URLs. Esta política descreve como tratamos os dados pessoais de quem utiliza o serviço.</p>

            <h2>2. Dados que coletamos</h2>
            <ul>
                <li><strong>Dados de conta:</strong> nome, e-mail e senha (criptografada) quando você cria uma conta;</li>
                <li><strong>Dados de uso:</strong> IP, data e hora de clique, agente do dispositivo e localização aproximada dos cliques em links rastreáveis;</li>
                <li><strong>Cookies e armazenamento local:</strong> para manter sessão e preferências.</li>
            </ul>

            <h2>3. Como usamos os dados</h2>
            <ul>
                <li>Fornecer e manter o serviço de encurtamento;</li>
                <li>Exibir métricas de cliques para donos dos links;</li>
                <li>Prevenir fraude e abuso (spam, malware);</li>
                <li>Comunicar mudanças no serviço.</li>
            </ul>

            <h2>4. Compartilhamento</h2>
            <p>Não vendemos seus dados. Podemos compartilhar dados com processadores de pagamento (Mercado Pago) exclusivamente para viabilizar cobranças, ou quando exigido por lei.</p>

            <h2>5. Métricas de links</h2>
            <p>Links rastreáveis registram dados (IP, horário, origem e localização aproximada) do visitante. Esses dados ficam visíveis apenas ao dono do link. Para fins de análise pública, o site pode exibir estatísticas agregadas e anônimas (totais de cliques e encurtamentos recentes).</p>

            <h2>6. LGPD</h2>
            <p>Respeitamos a Lei Geral de Proteção de Dados (Lei 13.709/2018). Você pode solicitar acesso, correção ou exclusão dos seus dados enviando e-mail para <strong>contato@seurl.com.br</strong>.</p>

            <h2>7. Retenção</h2>
            <p>Mantemos os dados apenas pelo tempo necessário. Contas inativas podem ter seus dados excluídos após um período sem uso.</p>

            <h2>8. Segurança</h2>
            <p>Aplicamos boas práticas de segurança, incluindo HTTPS nas conexões e criptografia de senhas. Nenhum método é 100% seguro; fazemos o melhor para proteger seus dados.</p>

            <h2>9. Cookies</h2>
            <p>Usamos cookies essenciais para autenticação e funcionalidades. Você pode bloqueá-los no navegador, mas algumas funções podem deixar de funcionar.</p>

            <h2>10. Contato</h2>
            <p>Dúvidas sobre privacidade: <strong>contato@seurl.com.br</strong>.</p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
</body>
</html>