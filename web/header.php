<?php
if (!function_exists('current_user')) {
    include __DIR__ . '/../config/auth.php';
}
$headerUser = current_user();
?>
<link rel="stylesheet" href="/css/app.css">
<header class="header">
    <div class="container nav">
        <a class="brand" href="/">Seurl</a>
        <ul class="menu">
            <li><a href="/">Encurtar</a></li>
            <li><a href="/index.php?page=planos">Planos</a></li>
            <li><a href="/index.php?page=blog">Blog</a></li>
            <?php if ($headerUser): ?>
                <li><a href="/index.php?page=acompanhamento">Acompanhamento</a></li>
                <?php if (($headerUser['nivel'] ?? 'cliente') === 'admin'): ?>
                    <li><a href="/index.php?page=admin">Admin</a></li>
                <?php endif; ?>
                <li><a href="/index.php?page=logout">Sair</a></li>
            <?php else: ?>
                <li><a href="/index.php?page=cadastro">Cadastro</a></li>
                <li><a href="/index.php?page=login">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
