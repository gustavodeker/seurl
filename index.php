<?php
// Verifique se um parâmetro 'page' está presente na URL
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Use um switch para determinar a ação com base no valor de 'page'
switch ($page) {
    /*  */
    case 'auth':
        include 'config/auth.php';
        break;
    case 'home':
        include 'web/home/home.php';
        break;
    case 'login':
        include 'web/acesso/login.php';
        break;

    case 'redirect':
        include 'web/home/redirect.php';
        break;
    
    #Blog
        case 'blog':
        include 'web/blog/index.php';
        break;
    case 'como-encurtar-links-corretamente':
        include 'web/blog/posts/como-encurtar-links-corretamente.php';
        break;
    case 'o-que-e-um-encurtador-de-url':
        include 'web/blog/posts/o-que-e-um-encurtador-de-url.php';
        break;
    case 'urls-curtas-no-marketing-digital':
        include 'web/blog/posts/urls-curtas-no-marketing-digital.php';
        break;

    default:
        include 'web/404/404.php'; // Página não encontrada
        break;
}