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

$go = query('go', '');
if ($go !== '1') {
    $continueUrl = app_url('index.php?page=redirect&c=' . urlencode($slug) . '&go=1');
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Redirecionando</title>
    </head>
    <body>
    <?php include __DIR__ . '/../header.php'; ?>
    <main class="main">
        <div class="container">
            <section class="panel redirect-preview-panel" style="max-width: 720px; margin: 0 auto;">
                <h1>Encurte sua url em <a href="<?= e(app_url('index.php?page=home')) ?>">seurl.com.br</a></h1>
                <p class="redirect-label">Destino</p>
                <p class="redirect-destination"><a href="<?= e($link['urldestino']) ?>" rel="nofollow noopener" target="_blank"><?= e($link['urldestino']) ?></a></p>
                <p class="redirect-countdown-text">
                    Redirecionando em
                    <strong id="redirect-countdown" data-seconds="5">00:05</strong>.
                </p>
                <p><a class="button redirect-go-now-btn" href="<?= e($continueUrl) ?>">Ir agora</a></p>
            </section>
        </div>
    </main>
    <style>
        .redirect-preview-panel {
            border: 1px solid #d9e2f4;
            border-radius: 14px;
            box-shadow: 0 10px 24px rgba(20, 35, 68, 0.08);
            text-align: center;
            padding: 34px 28px;
            background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        }
        .redirect-preview-panel h1 {
            margin: 0 0 14px;
            font-size: 36px;
            line-height: 1.2;
            color: #1b2b4b;
        }
        .redirect-preview-panel h1 a {
            color: #2b59d9;
            text-decoration: none;
        }
        .redirect-preview-panel h1 a:hover {
            text-decoration: underline;
        }
        .redirect-label {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #5d6f94;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .redirect-destination {
            margin: 8px auto 18px;
            max-width: 100%;
            word-break: break-all;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.35;
        }
        .redirect-destination a {
            color: #1b2b4b;
            text-decoration: none;
        }
        .redirect-destination a:hover {
            text-decoration: underline;
        }
        .redirect-countdown-text {
            margin: 0;
            color: #324569;
            font-size: 18px;
        }
        .redirect-go-now-btn {
            margin-top: 18px;
            min-width: 160px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #2b59d9;
            border-color: #2b59d9;
        }
    </style>
    <script>
        (function () {
            var countdown = document.getElementById('redirect-countdown');
            if (!countdown) {
                return;
            }

            var seconds = parseInt(countdown.getAttribute('data-seconds') || '5', 10);
            var targetUrl = <?= json_encode($continueUrl) ?>;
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

register_click($link);
redirect_absolute($link['urldestino']);
