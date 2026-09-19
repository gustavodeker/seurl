<?php
include __DIR__ . '/../../config/auth.php';

$cooldownSeconds = 0;
$emailValue = '';

if (is_post()) {
    $emailValue = input('email', '');
    $cooldownSeconds = can_send_password_reset($emailValue);

    if ($cooldownSeconds <= 0) {
        $usuario = find_user_by_email($emailValue);
        if ($usuario) {
            send_password_reset_email($usuario);
            log_action('solicitar_reset', 'usuarios', $usuario['id'], null, $usuario['id']);
        }
        $cooldownSeconds = EMAIL_RESEND_COOLDOWN_SECONDS;
        flash('success', 'Se o e-mail existir, o link de recuperação foi enviado.');
    } else {
        flash('error', 'Aguarde para tentar novamente.');
    }
}

if ($emailValue !== '') {
    $_SESSION['esqueci_email'] = $emailValue;
} elseif (!empty($_SESSION['esqueci_email'])) {
    $emailValue = (string) $_SESSION['esqueci_email'];
    $cooldownSeconds = can_send_password_reset($emailValue);
}

if ($cooldownSeconds < 0) {
    $cooldownSeconds = 0;
}

$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/../_head_adsense.php'; ?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Recuperar senha</title>
</head>
<body>
<?php include __DIR__ . '/../header.php'; ?>
<main class="main">
    <div class="container">
        <section class="panel" style="max-width: 560px; margin: 0 auto;">
            <h1>Recuperar senha</h1>
            <?php foreach ($messages as $message): ?>
                <div class="flash <?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <div id="cooldown-msg" class="flash info" style="display:none;"></div>
<form method="post" class="grid">
                <?= csrf_field() ?>
                <div>
                    <label>E-mail</label>
                    <input type="email" name="email" required value="<?= e($emailValue) ?>">
                </div>
                <button type="submit" id="cooldown-btn">Enviar link</button>
            </form>
        </section>
    </div>
</main>
<script>
(function () {
    var remaining = <?= (int) $cooldownSeconds ?>;
    var cooldownEmail = <?= json_encode(mb_strtolower(trim((string) $emailValue)), JSON_UNESCAPED_UNICODE) ?>;
    var msg = document.getElementById('cooldown-msg');
    var btn = document.getElementById('cooldown-btn');
    var emailInput = document.querySelector('input[name="email"]');
    if (!msg || !btn) return;

    function fmt(sec) {
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }

    function normalizedEmail() {
        if (!emailInput) return '';
        return String(emailInput.value || '').trim().toLowerCase();
    }

    function isSameEmail() {
        if (!cooldownEmail) return false;
        return normalizedEmail() === cooldownEmail;
    }

    function tick() {
        if (remaining > 0 && isSameEmail()) {
            btn.disabled = true;
            msg.style.display = 'block';
            msg.textContent = 'Aguarde ' + fmt(remaining) + ' para enviar novamente.';
        } else {
            btn.disabled = false;
            msg.style.display = 'none';
        }
    }

    tick();
    setInterval(function () {
        if (remaining > 0) {
            remaining -= 1;
        }
        tick();
    }, 1000);
    if (emailInput) {
        emailInput.addEventListener('input', tick);
    }
})();
</script>
</body>
</html>
