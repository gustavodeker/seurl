<?php
include __DIR__ . '/../../config/auth.php';
logout_user();
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
flash('success', 'Sessão encerrada.');
redirect_to('login');
