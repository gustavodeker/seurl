<?php
include __DIR__ . '/../../config/auth.php';

$slug = query('c', '');
$link = $slug ? find_redirect_link($slug) : null;

if (!$link) {
    http_response_code(404);
    exit('URL não encontrada.');
}

if (!empty($link['expira_em']) && strtotime($link['expira_em']) < time()) {
    http_response_code(410);
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Link expirado</title>
    </head>
    <body>
    <?php include __DIR__ . '/../header.php'; ?>
    <main class="main">
        <div class="container">
            <section class="panel" style="max-width: 520px; margin: 0 auto;">
                <h1>Link expirado</h1>
                <div class="flash error">Este link não está mais disponível.</div>
                <p>
                    Redirecionando para a página inicial em
                    <strong id="expired-countdown" data-seconds="5">00:05</strong>.
                </p>
            </section>
        </div>
    </main>
    <script>
        (function () {
            var countdown = document.getElementById('expired-countdown');
            if (!countdown) {
                return;
            }

            var seconds = parseInt(countdown.getAttribute('data-seconds') || '5', 10);
            var targetUrl = <?= json_encode(app_url('index.php?page=home')) ?>;
            var timer = null;

            function format(value) {
                var minutes = Math.floor(value / 60);
                var secs = value % 60;
                return String(minutes).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            }

            function tick() {
                if (seconds <= 0) {
                    if (timer) {
                        clearInterval(timer);
                    }
                    window.location.href = targetUrl;
                    return;
                }

                countdown.textContent = format(seconds);
                seconds -= 1;
            }

            tick();
            timer = setInterval(tick, 1000);
        })();
    </script>
    </body>
    </html>
    <?php
    exit;
}

if (!empty($link['senha_hash'])) {
    $erro = '';
    $lockRemaining = password_link_lock_remaining($slug);
    $remainingAttempts = password_link_remaining_attempts($slug);

    if (is_post()) {
        if (is_password_link_locked($slug)) {
            $lockRemaining = password_link_lock_remaining($slug);
            $erro = 'Muitas tentativas inválidas. Aguarde para tentar novamente.';
        } else {
            $senha = input('senha', '');
            if (password_verify($senha, $link['senha_hash'])) {
                reset_password_link_attempts($slug);
                register_click($link);
                redirect_absolute($link['urldestino']);
            }
            register_password_link_failure($slug);
            $lockRemaining = password_link_lock_remaining($slug);
            $remainingAttempts = password_link_remaining_attempts($slug);

            if ($lockRemaining > 0) {
                $erro = 'Muitas tentativas inválidas. Aguarde para tentar novamente.';
            } else {
                $erro = 'Senha inválida.';
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Link protegido</title>
    </head>
    <body>
    <?php include __DIR__ . '/../header.php'; ?>
    <main class="main">
        <div class="container">
            <section class="panel" style="max-width: 520px; margin: 0 auto;">
                <h1>Link protegido</h1>
                <?php if (!empty($erro)): ?><div class="flash error"><?= e($erro) ?></div><?php endif; ?>
                <?php if ($lockRemaining > 0): ?>
                    <p>
                        Você poderá tentar novamente em
                        <strong id="lock-countdown" data-seconds="<?= (int) $lockRemaining ?>">01:00</strong>.
                    </p>
                <?php else: ?>
                    <?php if ($remainingAttempts < PASSWORD_LINK_MAX_ATTEMPTS): ?>
                        <p>Tentativas restantes: <?= (int) $remainingAttempts ?> de <?= (int) PASSWORD_LINK_MAX_ATTEMPTS ?>.</p>
                    <?php endif; ?>
                    <form method="post" class="grid">
                        <?= csrf_field() ?>
                        <div>
                            <label>Senha</label>
                            <input type="password" name="senha" required>
                        </div>
                        <button type="submit">Acessar</button>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <script>
        (function () {
            var countdown = document.getElementById('lock-countdown');
            if (!countdown) {
                return;
            }

            var seconds = parseInt(countdown.getAttribute('data-seconds') || '0', 10);
            var timer = null;

            function format(value) {
                var minutes = Math.floor(value / 60);
                var secs = value % 60;
                return String(minutes).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            }

            function tick() {
                if (seconds <= 0) {
                    if (timer) {
                        clearInterval(timer);
                    }
                    window.location.reload();
                    return;
                }

                countdown.textContent = format(seconds);
                seconds -= 1;
            }

            tick();
            timer = setInterval(tick, 1000);
        })();
    </script>
    </body>
    </html>
    <?php
    exit;
}

register_click($link);
redirect_absolute($link['urldestino']);
