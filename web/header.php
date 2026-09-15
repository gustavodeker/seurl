<?php
if (!function_exists('current_user')) {
    include __DIR__ . '/../config/auth.php';
}
$headerUser = current_user();
?>
<link rel="stylesheet" href="/css/tailwind.css">
<link rel="stylesheet" href="/css/app.css">
<header class="header">
    <div class="container nav">
        <a class="brand" href="/">Seurl</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menu">☰</button>
        <ul class="menu" id="menu-principal">
            <li><a href="/">Encurtar</a></li>
            <li><a href="/index.php?page=planos">Planos</a></li>
            <li><a href="/index.php?page=blog">Blog</a></li>
            <?php if ($headerUser): ?>
                <li><a href="/index.php?page=acompanhamento">Acompanhamento</a></li>
                <li><a href="/index.php?page=meu-plano">Meu plano</a></li>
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
<script>
(() => {
    const toggle = document.querySelector('.menu-toggle');
    const menu = document.getElementById('menu-principal');
    if (!toggle || !menu) return;
    toggle.addEventListener('click', () => {
        const opened = menu.classList.toggle('menu-open');
        toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
        toggle.setAttribute('aria-label', opened ? 'Fechar menu' : 'Abrir menu');
    });
})();
</script>
