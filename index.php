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

    case 'blogpost':
        include 'web/blog/post.php';
        break;
        
    default:
        include 'web/404/404.php'; // Página não encontrada
        break;
}