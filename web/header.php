<?php
if (!function_exists('current_user')) {
    include __DIR__ . '/../config/auth.php';
}
$headerUser = current_user();
?>
<link rel="stylesheet" href="/css/tailwind.css">
<link rel="stylesheet" href="/css/app.css?v=4">
<header class="header">
    <div class="container nav">
        <a class="brand" href="/">
            <span class="brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            </span>
            Seurl
        </a>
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
