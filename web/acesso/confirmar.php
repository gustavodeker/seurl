<?php
include __DIR__ . '/../../config/auth.php';

$token = query('token', '');
if (!$token || !confirm_user_email($token)) {
    flash('error', 'Token de confirmação inválido ou expirado.');
} else {
    flash('success', 'E-mail confirmado. Faça login.');
}
redirect_to('login');
