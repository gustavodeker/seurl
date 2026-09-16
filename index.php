<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        include 'web/home/home.php';
        break;
    case 'planos':
        include 'web/home/planos.php';
        break;
    case 'login':
        include 'web/acesso/login.php';
        break;
    case 'cadastro':
        include 'web/acesso/cadastro.php';
        break;
    case 'confirmar':
        include 'web/acesso/confirmar.php';
        break;
    case 'esqueci':
        include 'web/acesso/esqueci.php';
        break;
    case 'reenviar-confirmacao':
        include 'web/acesso/reenviar_confirmacao.php';
        break;
    case 'redefinir':
        include 'web/acesso/redefinir.php';
        break;
    case 'logout':
        include 'web/acesso/logout.php';
        break;
    case 'acompanhamento':
    case 'dashboard':
        include 'web/dashboard/dashboard.php';
        break;
    case 'export_csv':
        include 'web/dashboard/export_csv.php';
        break;
    case 'acompanhamento-detalhes':
        include 'web/dashboard/link_details.php';
        break;
    case 'admin':
        include 'web/admin/admin.php';
        break;
    case 'admin-planos-funcoes':
        include 'web/admin/plan_features.php';
        break;
    case 'admin-logs':
        include 'web/admin/logs.php';
        break;
    case 'assinar-premium':
        include 'web/pagamento/assinar.php';
        break;
    case 'pagamento-sucesso':
        include 'web/pagamento/sucesso.php';
        break;
    case 'pagamento-falha':
        include 'web/pagamento/falha.php';
        break;
    case 'pagamento-pendente':
        include 'web/pagamento/pendente.php';
        break;
    case 'webhook-mp':
        include 'web/pagamento/webhook.php';
        break;
    case 'meu-plano':
        include 'web/pagamento/meu_plano.php';
        break;
    case 'cancelar-assinatura':
        include 'web/pagamento/cancelar_assinatura.php';
        break;
    case 'redirect':
        include 'web/home/redirect.php';
        break;
    case 'blog':
        include 'web/blog/index.php';
        break;
    case 'blogpost':
        include 'web/blog/post.php';
        break;
    case 'sobre':
        include 'web/home/sobre.php';
        break;
    case 'contato':
        include 'web/home/contato.php';
        break;
    case 'termos':
        include 'web/home/termos.php';
        break;
    case 'privacidade':
        include 'web/home/privacidade.php';
        break;
    default:
        include 'web/404/404.php';
        break;
}
