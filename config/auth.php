<?php

if (session_status() !== PHP_SESSION_ACTIVE) {

    session_start();

}



date_default_timezone_set('America/Sao_Paulo');



if (is_post() && !defined('CSRF_WHITELISTED')) {

    require_csrf();

}



function load_env($file)

{

    if (!is_file($file)) {

        return;

    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {

        $line = trim($line);

        if ($line === '' || $line[0] === '#') {

            continue;

        }

        $pos = strpos($line, '=');

        if ($pos === false) {

            continue;

        }

        $key = trim(substr($line, 0, $pos));

        $value = trim(substr($line, $pos + 1));

        $value = trim($value, '"');

        if (!getenv($key)) {

            putenv($key . '=' . $value);

        }

    }

}



load_env(dirname(__DIR__) . '/.env');



define('APP_ENV', getenv('APP_ENV') ?: 'prod');

define('APP_BASE_URL', getenv('APP_BASE_URL') ?: 'https://seurl.com.br');

define('APP_NAME', getenv('APP_NAME') ?: 'Seurl');

define('RESEND_API_KEY', getenv('RESEND_API_KEY') ?: 're_cw4nD2fb_FFDcC9QZRP3117wmPe5QTtkA');

define('RESEND_FROM', getenv('RESEND_FROM') ?: 'Seurl <no-reply@dataleave.com.br>');

define('MP_ACCESS_TOKEN', getenv('MP_ACCESS_TOKEN') ?: '');

define('MP_PUBLIC_KEY', getenv('MP_PUBLIC_KEY') ?: '');

define('MP_WEBHOOK_SECRET', getenv('MP_WEBHOOK_SECRET') ?: '');

define('MP_ENV', getenv('MP_ENV') ?: 'production');

define('MP_TEST_PAYER_EMAIL', getenv('MP_TEST_PAYER_EMAIL') ?: '');

define('MP_API_BASE', 'https://api.mercadopago.com');

define('MP_ITEM_TITLE', 'Seurl Premium - 1 mes');

define('MP_PREAPPROVAL_PLAN_ID', getenv('MP_PREAPPROVAL_PLAN_ID') ?: '');

define('ADSENSE_CLIENT', getenv('ADSENSE_CLIENT') ?: '');

const TRACKING_FREE_LIMIT = 10;
const TRACKING_PREMIUM_LIMIT = 0;
const PASSWORD_LINK_MAX_ATTEMPTS = 5;
const PASSWORD_LINK_LOCK_SECONDS = 60;
const URL_DESTINO_MAX_LENGTH = 2048;
const PASSWORD_LINK_MIN_LENGTH = 4;
const PASSWORD_LINK_MAX_LENGTH = 20;
const CATEGORY_NAME_MIN_LENGTH = 4;
const CATEGORY_NAME_MAX_LENGTH = 20;
const LINK_EXPIRES_MIN_SECONDS = 180;
const EMAIL_RESEND_COOLDOWN_SECONDS = 180;



$servidor = getenv('DB_HOST') ?: '191.252.38.111';

$porta = (int) (getenv('DB_PORT') ?: '3333');

$usuario = getenv('DB_USER') ?: 'externo';

$senha = getenv('DB_PASSWORD') ?: 'Sistema@123';

$banco = getenv('DB_NAME') ?: 'seurl';



try {

    $pdo = new PDO(

        "mysql:host={$servidor};port={$porta};dbname={$banco};charset=utf8mb4",

        $usuario,

        $senha,

        [

            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        ]

    );

} catch (PDOException $erro) {

    http_response_code(500);

    exit('Falha ao conectar ao banco.');

}



function db()

{

    global $pdo;

    return $pdo;

}



function app_url($path = '')

{

    return rtrim(APP_BASE_URL, '/') . '/' . ltrim($path, '/');

}



function e($value)

{

    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

}



function is_post()

{

    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

}



function csrf_token()

{

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    }

    return $_SESSION['csrf_token'];

}



function csrf_field()

{

    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';

}



function csrf_valid()

{

    $sent = $_POST['_token'] ?? '';

    $token = $_SESSION['csrf_token'] ?? '';

    return $sent !== '' && $token !== '' && hash_equals($token, $sent);

}



function require_csrf()

{

    if (!csrf_valid()) {

        http_response_code(419);

        exit('Requisição inválida. Recarregue a página e tente novamente.');

    }

}



function current_datetime()

{

    return date('Y-m-d H:i:s');

}



function current_page()

{

    return $_GET['page'] ?? 'home';

}



function input($key, $default = null)

{

    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;

}



function query($key, $default = null)

{

    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;

}



function flash($type, $message)

{

    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];

}



function consume_flash()

{

    $messages = $_SESSION['flash'] ?? [];

    unset($_SESSION['flash']);

    return $messages;

}



function redirect_to($page, $params = [])

{

    $query = http_build_query(array_merge(['page' => $page], $params));

    header('Location: index.php?' . $query);

    exit;

}



function redirect_absolute($url)

{

    header('Location: ' . $url);

    exit;

}



function random_token($length = 32)

{

    return bin2hex(random_bytes((int) ceil($length / 2)));

}



function uuid_v4()

{

    $data = random_bytes(16);

    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);

    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));

}



function is_trusted_proxy($ip)

{

    if (is_private_ip($ip)) {

        return true;

    }

    $trusted = array_filter(array_map('trim', explode(',', (string) getenv('TRUSTED_PROXIES'))));

    foreach ($trusted as $range) {

        if ($range !== '' && ip_in_range($ip, $range)) {

            return true;

        }

    }

    return false;

}



function ip_in_range($ip, $range)

{

    $range = trim((string) $range);

    if ($range === '') {

        return false;

    }

    if (strpos($range, '/') === false) {

        return $ip === $range;

    }

    [$subnet, $bits] = explode('/', $range, 2);

    $bits = (int) $bits;

    $ipLong = ip2long($ip);

    $netLong = ip2long($subnet);

    if ($ipLong === false || $netLong === false) {

        return false;

    }

    $mask = $bits === 0 ? 0 : (0xFFFFFFFF << (32 - $bits)) & 0xFFFFFFFF;

    return ($ipLong & $mask) === ($netLong & $mask);

}



function client_ip()

{

    $remote = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

    if (is_trusted_proxy($remote)) {

        foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP'] as $key) {

            if (empty($_SERVER[$key])) {

                continue;

            }

            $parts = explode(',', $_SERVER[$key]);

            foreach ($parts as $part) {

                $candidate = trim($part);

                if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_IP)) {

                    return $candidate;

                }

            }

        }

    }

    return $remote;

}



function client_user_agent()

{

    return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

}



function client_referer()

{

    return substr($_SERVER['HTTP_REFERER'] ?? '', 0, 255);

}



function password_is_strong($password)

{

    return (bool) preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d\W_]{8,}$/', $password);

}



function detect_browser($ua)

{

    $ua = (string) $ua;

    if (stripos($ua, 'Edg') !== false) return 'Edge';

    if (stripos($ua, 'OPR') !== false || stripos($ua, 'Opera') !== false) return 'Opera';

    if (stripos($ua, 'Chrome') !== false) return 'Chrome';

    if (stripos($ua, 'Firefox') !== false) return 'Firefox';

    if (stripos($ua, 'Safari') !== false) return 'Safari';

    return 'Desconhecido';

}



function detect_os($ua)

{

    $ua = (string) $ua;

    if (preg_match('/Windows/i', $ua)) return 'Windows';

    if (preg_match('/Android/i', $ua)) return 'Android';

    if (preg_match('/iPhone|iPad|iOS/i', $ua)) return 'iOS';

    if (preg_match('/Mac OS/i', $ua)) return 'Mac OS';

    if (preg_match('/Linux/i', $ua)) return 'Linux';

    return 'Desconhecido';

}



function detect_device($ua)

{

    $ua = (string) $ua;

    if (preg_match('/iPad|Tablet/i', $ua)) return 'Tablet';

    if (preg_match('/Mobile|Android|iPhone|IEMobile/i', $ua)) return 'Mobile';

    return 'Desktop';

}



function detect_origin_app($utmSource, $referer, $ua)

{

    $haystack = strtolower(trim(($utmSource ?? '') . ' ' . ($referer ?? '') . ' ' . ($ua ?? '')));

    if ($haystack === '') return 'outros';

    if (strpos($haystack, 'whatsapp') !== false) return 'whatsapp';

    if (strpos($haystack, 'youtube') !== false || strpos($haystack, 'youtu.be') !== false) return 'youtube';

    if (strpos($haystack, 'facebook') !== false || strpos($haystack, 'fb') !== false) return 'facebook';

    if (strpos($haystack, 'instagram') !== false || strpos($haystack, 'igshid') !== false) return 'instagram';

    return 'outros';

}



function is_private_ip($ip)

{

    return !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);

}



function geo_data($ip)

{

    $fallback = ['pais' => 'Desconhecido', 'estado' => 'Desconhecido', 'cidade' => 'Desconhecido'];

    if (!$ip || is_private_ip($ip)) {

        return $fallback;

    }



    $context = stream_context_create([

        'http' => [

            'method' => 'GET',

            'timeout' => 2,

            'ignore_errors' => true,

        ],

    ]);



    $response = @file_get_contents('http://ip-api.com/json/' . urlencode($ip) . '?fields=status,country,city,regionName', false, $context);

    if (!$response) {

        return $fallback;

    }



    $payload = json_decode($response, true);

    if (!is_array($payload) || ($payload['status'] ?? '') !== 'success') {

        return $fallback;

    }



    return [

        'pais' => $payload['country'] ?? 'Desconhecido',

        'estado' => $payload['regionName'] ?? 'Desconhecido',

        'cidade' => $payload['city'] ?? 'Desconhecido',

    ];

}



function fetch_one($sql, $params = [])

{

    $stmt = db()->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetch();

}



function fetch_all($sql, $params = [])

{

    $stmt = db()->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll();

}



function execute_sql($sql, $params = [])

{

    $stmt = db()->prepare($sql);

    return $stmt->execute($params);

}



function log_action($acao, $entidade, $entidadeId = null, $detalhes = null, $usuarioId = null)

{

    $payload = $detalhes;

    if (is_array($payload)) {

        $payload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    }



    execute_sql(

        'INSERT INTO logs_sistema (usuario_id, acao, entidade, entidade_id, detalhes, ip, user_agent, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',

        [

            $usuarioId,

            $acao,

            $entidade,

            $entidadeId,

            $payload,

            client_ip(),

            client_user_agent(),

            current_datetime(),

        ]

    );

}



function resend_email($to, $subject, $html)
{
    $from = RESEND_FROM;
    $body = json_encode([
        'from' => $from,
        'to' => [$to],
        'subject' => $subject,
        'html' => $html,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $response = false;
    $statusLine = '';

    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . RESEND_API_KEY,
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => 15,
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        $statusLine = 'HTTP ' . $httpCode . ($curlError ? ' CURL ' . $curlError : '');
        $ok = $response !== false && $httpCode >= 200 && $httpCode < 300;
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json

Authorization: Bearer " . RESEND_API_KEY . "

",
                'content' => $body,
                'timeout' => 15,
                'ignore_errors' => true,
            ],
        ]);
        $response = @file_get_contents('https://api.resend.com/emails', false, $context);
        $statusLine = $http_response_header[0] ?? '';
        $ok = $response !== false && strpos($statusLine, '200') !== false;
    }

    if (!$ok) {
        log_action('falha_envio_email', 'emails', null, [
            'to' => $to,
            'subject' => $subject,
            'from' => $from,
            'status' => $statusLine,
            'response' => $response,
        ]);
    }

    return $ok;
}


function create_email_token($usuarioId, $tipo, $minutes)

{

    execute_sql('UPDATE tokens_email SET usado_em = COALESCE(usado_em, ?) WHERE usuario_id = ? AND tipo = ? AND usado_em IS NULL', [current_datetime(), $usuarioId, $tipo]);



    $token = random_token(64);

    $expiresAt = date('Y-m-d H:i:s', time() + ($minutes * 60));



    execute_sql(

        'INSERT INTO tokens_email (usuario_id, tipo, token, expira_em, created_at) VALUES (?, ?, ?, ?, ?)',

        [$usuarioId, $tipo, $token, $expiresAt, current_datetime()]

    );



    return $token;

}



function send_confirmation_email($usuario)

{

    $token = create_email_token($usuario['id'], 'confirmacao', 1440);

    $link = app_url('index.php?page=confirmar&token=' . urlencode($token));

    $html = '<p>Confirme seu cadastro clicando no link abaixo:</p><p><a href="' . e($link) . '">' . e($link) . '</a></p>';

    return resend_email($usuario['email'], 'Confirme seu cadastro', $html);

}



function send_password_reset_email($usuario)

{

    $token = create_email_token($usuario['id'], 'recuperacao', 30);

    $link = app_url('index.php?page=redefinir&token=' . urlencode($token));

    $html = '<p>Redefina sua senha clicando no link abaixo:</p><p><a href="' . e($link) . '">' . e($link) . '</a></p>';

    return resend_email($usuario['email'], 'Redefinir senha', $html);

}

function email_resend_cooldown_remaining($email, $tipo)
{
    $email = mb_strtolower(trim((string) $email));
    if ($email === '') {
        return 0;
    }

    $token = fetch_one(
        'SELECT t.created_at
         FROM tokens_email t
         INNER JOIN usuarios u ON u.id = t.usuario_id
         WHERE u.email = ? AND t.tipo = ?
         ORDER BY t.created_at DESC
         LIMIT 1',
        [$email, $tipo]
    );

    if (!$token || empty($token['created_at'])) {
        return 0;
    }

    $lastTs = strtotime((string) $token['created_at']);
    if ($lastTs === false) {
        return 0;
    }

    $remaining = ($lastTs + EMAIL_RESEND_COOLDOWN_SECONDS) - time();
    return $remaining > 0 ? $remaining : 0;
}

function can_send_password_reset($email)
{
    return email_resend_cooldown_remaining($email, 'recuperacao');
}

function can_resend_confirmation($email)
{
    return email_resend_cooldown_remaining($email, 'confirmacao');
}



function resend_confirmation_for_user($usuario, $actorId = null)

{

    if (!$usuario) {

        return 'Usuário não encontrado.';

    }



    if (!empty($usuario['email_confirmado_em'])) {

        return 'E-mail ja confirmado.';

    }



    if (!send_confirmation_email($usuario)) {

        return 'Falha ao reenviar e-mail de confirmação.';

    }



    log_action('reenviar_confirmacao', 'usuarios', $usuario['id'], ['email' => $usuario['email']], $actorId ?: $usuario['id']);

    return null;

}



function resend_confirmation_request($email)

{

    $usuario = find_user_by_email($email);

    if (!$usuario || !empty($usuario['email_confirmado_em'])) {

        return null;

    }



    resend_confirmation_for_user($usuario, $usuario['id']);

    return null;

}



function find_user_by_email($email)

{

    return fetch_one('SELECT * FROM usuarios WHERE email = ? LIMIT 1', [mb_strtolower(trim($email))]);

}



function find_user_by_id($id)

{

    return fetch_one('SELECT * FROM usuarios WHERE id = ? LIMIT 1', [$id]);

}



function active_token($token, $tipo)

{

    return fetch_one(

        'SELECT * FROM tokens_email WHERE token = ? AND tipo = ? AND usado_em IS NULL AND expira_em >= ? LIMIT 1',

        [$token, $tipo, current_datetime()]

    );

}



function ensure_admin_bootstrap($usuarioId)

{

    $admin = fetch_one("SELECT id FROM usuarios WHERE nivel = 'admin' LIMIT 1");

    if (!$admin) {

        execute_sql('UPDATE usuarios SET nivel = ? WHERE id = ?', ['admin', $usuarioId]);

        log_action('bootstrap_admin', 'usuarios', $usuarioId, 'Primeiro admin promovido automaticamente', $usuarioId);

    }

}



function confirm_user_email($token)

{

    $record = active_token($token, 'confirmacao');

    if (!$record) {

        return false;

    }



    execute_sql('UPDATE usuarios SET email_confirmado_em = COALESCE(email_confirmado_em, ?), updated_at = ? WHERE id = ?', [current_datetime(), current_datetime(), $record['usuario_id']]);

    execute_sql('UPDATE tokens_email SET usado_em = ? WHERE id = ?', [current_datetime(), $record['id']]);

    ensure_admin_bootstrap($record['usuario_id']);

    log_action('confirmacao_email', 'usuarios', $record['usuario_id'], null, $record['usuario_id']);

    return true;

}



function register_user($nome, $email, $password)

{

    $nome = trim($nome);

    $email = mb_strtolower(trim($email));



    if ($nome === '' || mb_strlen($nome) < 3) {

        return 'Nome inválido.';

    }



    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        return 'E-mail inválido.';

    }



    if (!password_is_strong($password)) {

        return 'Senha deve ter ao menos 8 caracteres com letras e números.';

    }



    if (find_user_by_email($email)) {

        return 'E-mail já cadastrado.';

    }



    $id = uuid_v4();

    execute_sql(

        'INSERT INTO usuarios (id, nome, email, senha_hash, created_at, updated_at, plano, plano_status, plano_origem) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',

        [$id, $nome, $email, password_hash($password, PASSWORD_DEFAULT), current_datetime(), current_datetime(), 'gratis', 'ativo', 'manual']

    );



    $usuario = find_user_by_id($id);

    send_confirmation_email($usuario);

    log_action('cadastro', 'usuarios', $id, ['email' => $email], $id);

    return null;

}



function login_user($email, $password)

{

    $usuario = find_user_by_email($email);

    if (!$usuario || !password_verify($password, $usuario['senha_hash'])) {

        return [null, 'Dados inválidos.'];

    }



    if (empty($usuario['email_confirmado_em'])) {

        return [null, 'Confirmar cadastro no e-mail informado.'];

    }



    if (($usuario['plano_status'] ?? 'ativo') !== 'ativo') {

        return [null, 'Plano inativo.'];

    }



    $sessionToken = random_token(64);

    execute_sql('UPDATE usuarios SET sessao_token = ?, ultimo_login_em = ?, updated_at = ? WHERE id = ?', [$sessionToken, current_datetime(), current_datetime(), $usuario['id']]);

    execute_sql('UPDATE sessoes_ativas SET encerrada_em = ? WHERE usuario_id = ? AND encerrada_em IS NULL', [current_datetime(), $usuario['id']]);

    execute_sql(

        'INSERT INTO sessoes_ativas (usuario_id, session_id, sessao_token, ip, user_agent, created_at, ultimo_ping_em, encerrada_em)
         VALUES (?, ?, ?, ?, ?, ?, ?, NULL)
         ON DUPLICATE KEY UPDATE
            usuario_id = VALUES(usuario_id),
            sessao_token = VALUES(sessao_token),
            ip = VALUES(ip),
            user_agent = VALUES(user_agent),
            ultimo_ping_em = VALUES(ultimo_ping_em),
            encerrada_em = NULL',

        [$usuario['id'], session_id(), $sessionToken, client_ip(), client_user_agent(), current_datetime(), current_datetime()]

    );



    $_SESSION['usuario_id'] = $usuario['id'];

    $_SESSION['sessao_token'] = $sessionToken;

    unset($_SESSION['link_access']);



    log_action('login', 'usuarios', $usuario['id'], null, $usuario['id']);

    return [find_user_by_id($usuario['id']), null];

}



function logout_user($log = true)

{

    $usuario = current_user(false);

    if ($usuario) {

        execute_sql('UPDATE sessoes_ativas SET encerrada_em = ?, ultimo_ping_em = ? WHERE session_id = ? AND encerrada_em IS NULL', [current_datetime(), current_datetime(), session_id()]);

        execute_sql('UPDATE usuarios SET sessao_token = NULL, updated_at = ? WHERE id = ?', [current_datetime(), $usuario['id']]);

        if ($log) {

            log_action('logout', 'usuarios', $usuario['id'], null, $usuario['id']);

        }

    }



    $_SESSION = [];

    if (session_status() === PHP_SESSION_ACTIVE && ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);

    }

    if (session_status() === PHP_SESSION_ACTIVE) {

        session_destroy();

    }

}



function current_user($touch = true)

{

    static $user = null;

    static $loaded = false;



    if ($loaded) {

        return $user;

    }



    $loaded = true;

    $userId = $_SESSION['usuario_id'] ?? null;

    $sessionToken = $_SESSION['sessao_token'] ?? null;

    if (!$userId || !$sessionToken) {

        return null;

    }



    $usuario = fetch_one('SELECT * FROM usuarios WHERE id = ? LIMIT 1', [$userId]);

    if (!$usuario || ($usuario['sessao_token'] ?? null) !== $sessionToken || empty($usuario['email_confirmado_em'])) {

        $_SESSION = [];

        return null;

    }



    if ($touch) {

        execute_sql('UPDATE sessoes_ativas SET ultimo_ping_em = ? WHERE session_id = ? AND encerrada_em IS NULL', [current_datetime(), session_id()]);

    }



    $user = $usuario;

    return $user;

}



function require_auth()

{

    if (!current_user()) {

        flash('error', 'Faça login para continuar.');

        redirect_to('login');

    }

}



function require_admin()

{

    $usuario = current_user();

    if (!$usuario || ($usuario['nivel'] ?? 'cliente') !== 'admin') {

        http_response_code(403);

        exit('Acesso negado.');

    }

}



function current_plan($usuario = null)

{

    if (!$usuario) {

        return 'anonimo';

    }



    if (($usuario['plano_status'] ?? 'ativo') !== 'ativo') {

        return 'anonimo';

    }



    if (!empty($usuario['plano_fim']) && strtotime($usuario['plano_fim']) < time()) {

        return 'gratis';

    }



    return $usuario['plano'] ?: 'gratis';

}



function plan_feature_defaults()

{

    return [

        'anonimo' => [

            'tracking' => false,

            'expiration' => false,

            'password' => false,

            'qrcode' => false,

            'categories' => false,

            'custom_slug' => false,

            'edit_destination' => false,

            'category_metrics' => false,

            'peak_hours' => false,

        ],

        'gratis' => [

            'tracking' => true,

            'expiration' => true,

            'password' => true,

            'qrcode' => true,

            'categories' => false,

            'custom_slug' => false,

            'edit_destination' => false,

            'category_metrics' => false,

            'peak_hours' => false,

        ],

        'premium' => [

            'tracking' => true,

            'expiration' => true,

            'password' => true,

            'qrcode' => true,

            'categories' => true,

            'custom_slug' => true,

            'edit_destination' => true,

            'category_metrics' => true,

            'peak_hours' => true,

        ],

    ];

}


function plan_feature_keys()

{

    return array_keys(plan_feature_defaults()['premium']);

}


function ensure_plan_features_schema()

{

    static $ready = false;
    if ($ready) {
        return;
    }

    execute_sql(
        'CREATE TABLE IF NOT EXISTS plano_funcoes (
            plano VARCHAR(20) NOT NULL,
            funcao VARCHAR(60) NOT NULL,
            ativo TINYINT(1) NOT NULL DEFAULT 1,
            updated_at DATETIME NULL,
            PRIMARY KEY (plano, funcao)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $ready = true;

}


function load_plan_features_matrix()

{

    $matrix = plan_feature_defaults();

    try {
        $rows = fetch_all('SELECT plano, funcao, ativo FROM plano_funcoes WHERE plano IN ("gratis", "premium")');
    } catch (Throwable $e) {
        return $matrix;
    }

    foreach ($rows as $row) {
        $plano = $row['plano'] ?? '';
        $funcao = $row['funcao'] ?? '';
        if (!isset($matrix[$plano][$funcao])) {
            continue;
        }

        $matrix[$plano][$funcao] = (int) ($row['ativo'] ?? 0) === 1;
    }

    return $matrix;

}


function plan_price_defaults()

{

    return [
        'premium' => 499,
    ];

}


function plan_limit_defaults()

{

    return [
        'gratis' => [
            'links_com_acompanhamento' => TRACKING_FREE_LIMIT,
        ],
        'premium' => [
            'links_com_acompanhamento' => TRACKING_PREMIUM_LIMIT,
        ],
    ];

}


function ensure_plan_limits_schema()

{

    static $ready = false;
    if ($ready) {
        return;
    }

    execute_sql(
        'CREATE TABLE IF NOT EXISTS plano_limites (
            plano VARCHAR(20) NOT NULL,
            chave VARCHAR(60) NOT NULL,
            valor INT NOT NULL DEFAULT 0,
            updated_at DATETIME NULL,
            PRIMARY KEY (plano, chave)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $ready = true;

}


function plan_limit_value($plano, $chave)

{

    $defaults = plan_limit_defaults();
    $defaultValue = (int) ($defaults[$plano][$chave] ?? 0);

    try {
        $row = fetch_one('SELECT valor FROM plano_limites WHERE plano = ? AND chave = ? LIMIT 1', [$plano, $chave]);
    } catch (Throwable $e) {
        return $defaultValue;
    }

    if (!$row) {
        return $defaultValue;
    }

    return max(0, (int) ($row['valor'] ?? $defaultValue));

}


function plan_shared_links_limit($plano)

{

    $value = plan_limit_value($plano, 'links_com_acompanhamento');
    if ($value > 0) {
        return $value;
    }

    return plan_limit_value($plano, 'links_compartilhados');

}


function plan_public_tracking_label($plano)

{

    $limit = plan_shared_links_limit($plano);
    if ($limit > 0) {
        return $limit . ' links com acompanhamento';
    }

    return 'Links ilimitados com acompanhamento';

}


function ensure_plan_prices_schema()

{

    static $ready = false;
    if ($ready) {
        return;
    }

    execute_sql(
        'CREATE TABLE IF NOT EXISTS plano_precos (
            plano VARCHAR(20) NOT NULL PRIMARY KEY,
            valor_centavos INT NOT NULL,
            updated_at DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $ready = true;

}


function plan_price_cents($plan)

{

    $defaults = plan_price_defaults();
    $defaultValue = (int) ($defaults[$plan] ?? 0);

    try {
        $row = fetch_one('SELECT valor_centavos FROM plano_precos WHERE plano = ? LIMIT 1', [$plan]);
    } catch (Throwable $e) {
        return $defaultValue;
    }

    if (!$row) {
        return $defaultValue;
    }

    return max(0, (int) ($row['valor_centavos'] ?? $defaultValue));

}


function plan_price_display($plan)

{

    $value = plan_price_cents($plan) / 100;
    return 'R$ ' . number_format($value, 2, ',', '.');

}


function admin_plan_price_formatted_input($plan)

{

    $value = plan_price_cents($plan) / 100;
    return number_format($value, 2, ',', '.');

}


function parse_money_to_cents($raw)

{

    $value = trim((string) $raw);
    if ($value === '') {
        return null;
    }

    $normalized = str_replace(['R$', 'r$', ' '], '', $value);
    $normalized = str_replace('.', '', $normalized);
    $normalized = str_replace(',', '.', $normalized);

    if (!is_numeric($normalized)) {
        return null;
    }

    $number = (float) $normalized;
    if ($number <= 0) {
        return null;
    }

    return (int) round($number * 100);

}


function plan_can($feature, $usuario = null)

{

    $plan = current_plan($usuario);

    static $matrix = null;

    if ($matrix === null) {
        $matrix = load_plan_features_matrix();
    }



    return $matrix[$plan][$feature] ?? false;

}



function tracked_links_count($usuarioId)

{

    $row = fetch_one('SELECT COUNT(*) AS total FROM urls WHERE usuario_id = ? AND tracking_ativo = 1 AND ativo = 1', [$usuarioId]);

    return (int) ($row['total'] ?? 0);

}



function validate_slug($slug)

{

    return (bool) preg_match('/^[A-Za-z0-9_-]{3,40}$/', $slug);

}



function is_alphanumeric_between($value, $minLength, $maxLength)

{

    $length = mb_strlen((string) $value);
    if ($length < $minLength || $length > $maxLength) {
        return false;
    }

    return (bool) preg_match('/^[A-Za-z0-9]+$/', (string) $value);

}



function slug_exists($slug)

{

    return (bool) fetch_one('SELECT url FROM urls WHERE url = ? LIMIT 1', [$slug]);

}



function generate_slug($length = 6)

{

    $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

    $max = strlen($chars) - 1;

    do {

        $slug = '';

        for ($i = 0; $i < $length; $i++) {

            $slug .= $chars[random_int(0, $max)];

        }

    } while (slug_exists($slug));



    return $slug;

}



function build_short_url($slug)

{

    return app_url($slug);

}



function build_qr_code_url($slug)

{

    return 'https://quickchart.io/qr?size=220&text=' . rawurlencode(build_short_url($slug));

}



function ensure_not_banned_url($url)

{

    $ip = client_ip();

    $ipBlocked = fetch_one('SELECT id FROM ban_ip WHERE ip = ? LIMIT 1', [$ip]);

    if ($ipBlocked) {

        return 'IP banido.';

    }



    $term = fetch_one('SELECT urldestino FROM ban_urldestino WHERE ? LIKE CONCAT("%", urldestino, "%") LIMIT 1', [$url]);

    if ($term) {

        return 'Destino bloqueado.';

    }



    return null;

}



function create_link($payload, $usuario = null)

{

    $destino = trim($payload['urldestino'] ?? '');

    $customSlug = trim($payload['slug'] ?? '');

    $password = trim($payload['senha_link'] ?? '');

    $expiresAt = trim($payload['expira_em'] ?? '');

    $categoryId = trim($payload['categoria_id'] ?? '');
    $newCategoryName = trim($payload['categoria_nova'] ?? '');
    $inputType = trim((string) ($payload['tipo_link'] ?? ($usuario ? 'sem_acompanhamento' : 'anonimo')));
    $generateQrCodeRaw = trim((string) ($payload['gerar_qrcode'] ?? '0'));
    $generateQrCode = ($generateQrCodeRaw === '1');

    $tracking = !empty($payload['tracking_ativo']);

    $plan = current_plan($usuario);



    if ($destino === '' || mb_strlen($destino) > URL_DESTINO_MAX_LENGTH || !filter_var($destino, FILTER_VALIDATE_URL)) {

        return [null, 'URL inválida. Use uma URL válida com até 2048 caracteres.'];

    }



    $banError = ensure_not_banned_url($destino);

    if ($banError) {

        return [null, $banError];

    }



    if (!$usuario) {

        $tracking = false;

        $customSlug = '';

        $password = '';

        $expiresAt = '';

        $categoryId = '';
        $newCategoryName = '';
        $generateQrCodeRaw = '0';
        $generateQrCode = false;
        $inputType = 'anonimo';

    }

    if (!in_array($inputType, ['anonimo', 'sem_acompanhamento', 'com_acompanhamento'], true)) {

        return [null, 'Tipo inválido. Valores aceitos: anônimo, sem acompanhamento ou com acompanhamento.'];

    }

    if (!in_array($generateQrCodeRaw, ['0', '1'], true)) {

        return [null, 'Opção de QR Code inválida. Valores aceitos: Sim ou Não.'];

    }

    if ($usuario) {
        $tracking = ($inputType === 'com_acompanhamento');
    }



    if ($tracking && !plan_can('tracking', $usuario)) {

        return [null, 'Plano atual não permite rastreamento.'];

    }



    if ($tracking && plan_shared_links_limit($plan) > 0 && tracked_links_count($usuario['id']) >= plan_shared_links_limit($plan)) {

        return [null, 'Limite do plano grátis atingido para links com acompanhamento.'];

    }



    if ($password !== '' && !plan_can('password', $usuario)) {

        return [null, 'Plano atual não permite senha no link.'];

    }



    if ($expiresAt !== '' && !plan_can('expiration', $usuario)) {

        return [null, 'Plano atual não permite expiração.'];

    }



    if (($categoryId !== '' || $newCategoryName !== '') && !plan_can('categories', $usuario)) {

        return [null, 'Plano atual não permite categorias.'];

    }



    

    if ($generateQrCode && !plan_can('qrcode', $usuario)) {

        return [null, 'Plano atual não permite QR Code.'];

    }



    if ($password !== '' && !is_alphanumeric_between($password, PASSWORD_LINK_MIN_LENGTH, PASSWORD_LINK_MAX_LENGTH)) {

        return [null, 'Senha do link deve ser alfanumérica entre 4 e 20 caracteres.'];

    }



    $expiresDateTime = null;
    if ($expiresAt !== '') {

        if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $expiresAt)) {

            return [null, 'Data de expiração inválida.'];

        }

        $expiresDateTime = DateTime::createFromFormat('Y-m-d\TH:i', $expiresAt);
        $dateErrors = DateTime::getLastErrors();
        if (!$expiresDateTime || !empty($dateErrors['warning_count']) || !empty($dateErrors['error_count'])) {

            return [null, 'Data de expiração inválida.'];

        }

        if ($expiresDateTime->getTimestamp() < (time() + LINK_EXPIRES_MIN_SECONDS)) {

            return [null, 'Expiração deve ser de no mínimo 3 minutos a partir de agora.'];

        }

    }



    if ($customSlug !== '') {

        if (!plan_can('custom_slug', $usuario)) {

            return [null, 'Plano atual não permite URL personalizada.'];

        }

        if (!validate_slug($customSlug)) {

            return [null, 'Slug inválida. Use de 3 a 40 caracteres com letras, números, traço (-) e underline (_).'];

        }

        if (slug_exists($customSlug)) {

            return [null, 'Slug já em uso.'];

        }

        $slug = $customSlug;

        $customFlag = 1;

    } else {

        $slug = generate_slug();

        $customFlag = 0;

    }



    $category = null;

    $categoryName = 'Sem categoria';

    if ($categoryId === '__nova__') {

        if ($newCategoryName === '') {

            return [null, 'Informe o nome da nova categoria.'];

        }

        if (!is_alphanumeric_between($newCategoryName, CATEGORY_NAME_MIN_LENGTH, CATEGORY_NAME_MAX_LENGTH)) {

            return [null, 'Nova categoria deve ser alfanumérica entre 4 e 20 caracteres.'];

        }

        $existingCategory = fetch_one('SELECT * FROM categorias WHERE usuario_id = ? AND nome = ? LIMIT 1', [$usuario['id'], $newCategoryName]);

        if ($existingCategory) {

            $category = $existingCategory;

        } else {

            $newCategoryId = uuid_v4();

            execute_sql('INSERT INTO categorias (id, usuario_id, nome, created_at) VALUES (?, ?, ?, ?)', [$newCategoryId, $usuario['id'], $newCategoryName, current_datetime()]);

            $category = fetch_one('SELECT * FROM categorias WHERE id = ? AND usuario_id = ? LIMIT 1', [$newCategoryId, $usuario['id']]);

            log_action('criar_categoria', 'categorias', $newCategoryId, ['nome' => $newCategoryName], $usuario['id']);

        }

        $categoryName = $category['nome'];

    } elseif ($categoryId !== '') {

        $category = fetch_one('SELECT * FROM categorias WHERE id = ? AND usuario_id = ? LIMIT 1', [$categoryId, $usuario['id']]);

        if (!$category) {

            return [null, 'Categoria inválida. Selecione uma categoria existente ou crie uma nova alfanumérica (4 a 20 caracteres).'];

        }

        $categoryName = $category['nome'];

    }



    $ip = client_ip();

    $ua = client_user_agent();

    $geo = geo_data($ip);

    $senhaHash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;

    $expireSql = $expiresDateTime ? $expiresDateTime->format('Y-m-d H:i:s') : null;

    $usuarioId = $usuario['id'] ?? null;

    $nome = $usuario['nome'] ?? 'Anônimo';

    $tipo = $inputType;

    $qrCode = $generateQrCode ? build_qr_code_url($slug) : null;



    execute_sql(

        'INSERT INTO urls (url, urldestino, tipo, usuario, nome, ip, categoria, pais, estado, cidade, so, dispositivo, navegador, created_at, usuario_id, tracking_ativo, slug_customizada, senha_hash, expira_em, categoria_id, ativo, qr_code_url, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',

        [

            $slug,

            $destino,

            $tipo,

            0,

            $nome,

            $ip,

            $categoryName,

            $geo['pais'],

            $geo['estado'],

            $geo['cidade'],

            detect_os($ua),

            detect_device($ua),

            detect_browser($ua),

            current_datetime(),

            $usuarioId,

            $tracking ? 1 : 0,

            $customFlag,

            $senhaHash,

            $expireSql,

            $category['id'] ?? null,

            1,

            $qrCode,

            current_datetime(),

        ]

    );



    log_action('criar_link', 'urls', $slug, ['tracking_ativo' => $tracking, 'gerar_qrcode' => $generateQrCode, 'plano' => $plan], $usuarioId);

    return [fetch_one('SELECT * FROM urls WHERE url = ? LIMIT 1', [$slug]), null];

}



function list_user_categories($usuarioId)

{

    return fetch_all('SELECT * FROM categorias WHERE usuario_id = ? ORDER BY nome ASC', [$usuarioId]);

}



function create_category($usuario, $nome)

{

    if (!plan_can('categories', $usuario)) {

        return 'Plano atual não permite categorias.';

    }



    $nome = trim($nome);

    if ($nome === '') {

        return 'Nome da categoria é obrigatório.';

    }



    $exists = fetch_one('SELECT id FROM categorias WHERE usuario_id = ? AND nome = ? LIMIT 1', [$usuario['id'], $nome]);

    if ($exists) {

        return 'Categoria já existe.';

    }



    $id = uuid_v4();

    execute_sql('INSERT INTO categorias (id, usuario_id, nome, created_at) VALUES (?, ?, ?, ?)', [$id, $usuario['id'], $nome, current_datetime()]);

    log_action('criar_categoria', 'categorias', $id, ['nome' => $nome], $usuario['id']);

    return null;

}



function build_user_links_filters($usuario, $filters = [])

{

    $where = ['usuario_id = ?', 'ativo = 1'];

    $params = [$usuario['id']];



    if (!empty($filters['categoria_id'])) {

        $where[] = 'categoria_id = ?';

        $params[] = $filters['categoria_id'];

    }


    if (!empty($filters['tracking_tipo'])) {
        if ($filters['tracking_tipo'] === 'rastreavel') {
            $where[] = 'tracking_ativo = 1';
        } elseif ($filters['tracking_tipo'] === 'nao_rastreavel') {
            $where[] = 'tracking_ativo = 0';
        }
    }

    if (!empty($filters['search'])) {
        $where[] = '(url LIKE ? OR urldestino LIKE ?)';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }


    return [$where, $params];

}



function list_user_links($usuario, $filters = [], $limit = 200, $offset = 0)

{

    [$where, $params] = build_user_links_filters($usuario, $filters);

    $limit = max(1, (int) $limit);

    $offset = max(0, (int) $offset);

    return fetch_all('SELECT * FROM urls WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset, $params);

}



function count_user_links($usuario, $filters = [])

{

    [$where, $params] = build_user_links_filters($usuario, $filters);

    $row = fetch_one('SELECT COUNT(*) AS total FROM urls WHERE ' . implode(' AND ', $where), $params);

    return (int) ($row['total'] ?? 0);

}


function list_user_trackable_links_stats($usuario, $filters = [], $limit = 10, $offset = 0)
{
    $where = ['u.usuario_id = ?', 'u.ativo = 1', 'u.tracking_ativo = 1'];
    $params = [$usuario['id']];

    if (!empty($filters['categoria_id'])) {
        $where[] = 'u.categoria_id = ?';
        $params[] = $filters['categoria_id'];
    }

    if (!empty($filters['search'])) {
        $where[] = '(u.url LIKE ? OR u.urldestino LIKE ?)';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }

    $limit = max(1, (int) $limit);
    $offset = max(0, (int) $offset);

    return fetch_all(
        'SELECT u.url, u.urldestino, u.categoria, u.categoria_id, u.senha_hash, u.expira_em, u.created_at, u.qr_code_url,
                COUNT(c.url) AS total_clicks,
                COUNT(DISTINCT c.ip) AS unique_clicks,
                COALESCE(SUM(CASE WHEN c.click_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END), 0) AS clicks_7d,
                MAX(c.click_at) AS last_click_at
         FROM urls u
         LEFT JOIN clicks c ON c.url = u.url AND c.usuario_id = u.usuario_id
         WHERE ' . implode(' AND ', $where) . '
         GROUP BY u.url, u.urldestino, u.categoria, u.categoria_id, u.senha_hash, u.expira_em, u.created_at, u.qr_code_url
         ORDER BY u.created_at DESC
         LIMIT ' . $limit . ' OFFSET ' . $offset,
        $params
    );
}


function count_user_trackable_links($usuario, $filters = [])
{
    $where = ['usuario_id = ?', 'ativo = 1', 'tracking_ativo = 1'];
    $params = [$usuario['id']];

    if (!empty($filters['categoria_id'])) {
        $where[] = 'categoria_id = ?';
        $params[] = $filters['categoria_id'];
    }

    if (!empty($filters['search'])) {
        $where[] = '(url LIKE ? OR urldestino LIKE ?)';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }

    $row = fetch_one('SELECT COUNT(*) AS total FROM urls WHERE ' . implode(' AND ', $where), $params);
    return (int) ($row['total'] ?? 0);
}


function user_link($usuarioId, $slug)

{

    return fetch_one('SELECT * FROM urls WHERE url = ? AND usuario_id = ? LIMIT 1', [$slug, $usuarioId]);

}



function update_link_destination($usuario, $slug, $destino)

{

    if (!plan_can('edit_destination', $usuario)) {

        return 'Plano atual não permite editar destino mantendo slug.';

    }



    if ($destino === '' || mb_strlen($destino) > URL_DESTINO_MAX_LENGTH || !filter_var($destino, FILTER_VALIDATE_URL)) {

        return 'URL inválida. Use uma URL válida com até 2048 caracteres.';

    }



    $link = user_link($usuario['id'], $slug);

    if (!$link) {

        return 'Link não encontrado.';

    }



    execute_sql('UPDATE urls SET urldestino = ?, updated_at = ? WHERE url = ? AND usuario_id = ?', [$destino, current_datetime(), $slug, $usuario['id']]);

    log_action('editar_destino', 'urls', $slug, ['urldestino' => $destino], $usuario['id']);

    return null;

}



function update_link_category($usuario, $slug, $categoryId, $newCategoryName = '')

{

    $link = user_link($usuario['id'], $slug);

    if (!$link) {

        return 'Link não encontrado.';

    }



    $category = null;
    $categoryName = 'Sem categoria';
    $newCategoryName = trim($newCategoryName);

    if ($categoryId === '__nova__') {
        if (!plan_can('categories', $usuario)) {
            return 'Plano atual não permite categorias.';
        }
        if ($newCategoryName === '') {
            return 'Informe o nome da nova categoria.';
        }
        if (!is_alphanumeric_between($newCategoryName, CATEGORY_NAME_MIN_LENGTH, CATEGORY_NAME_MAX_LENGTH)) {
            return 'Nova categoria deve ser alfanumérica entre 4 e 20 caracteres.';
        }

        $existingCategory = fetch_one('SELECT * FROM categorias WHERE usuario_id = ? AND nome = ? LIMIT 1', [$usuario['id'], $newCategoryName]);
        if ($existingCategory) {
            $category = $existingCategory;
        } else {
            $newCategoryId = uuid_v4();
            execute_sql('INSERT INTO categorias (id, usuario_id, nome, created_at) VALUES (?, ?, ?, ?)', [$newCategoryId, $usuario['id'], $newCategoryName, current_datetime()]);
            $category = fetch_one('SELECT * FROM categorias WHERE id = ? AND usuario_id = ? LIMIT 1', [$newCategoryId, $usuario['id']]);
            log_action('criar_categoria', 'categorias', $newCategoryId, ['nome' => $newCategoryName], $usuario['id']);
        }
        $categoryName = $category['nome'];
    } elseif ($categoryId !== '') {
        $category = fetch_one('SELECT * FROM categorias WHERE id = ? AND usuario_id = ? LIMIT 1', [$categoryId, $usuario['id']]);
        if (!$category) {
            return 'Categoria inválida.';
        }
        $categoryName = $category['nome'];
    }



    execute_sql('UPDATE urls SET categoria_id = ?, categoria = ?, updated_at = ? WHERE url = ? AND usuario_id = ?', [$category['id'] ?? null, $categoryName, current_datetime(), $slug, $usuario['id']]);

    log_action('trocar_categoria', 'urls', $slug, ['categoria_id' => $category['id'] ?? null], $usuario['id']);

    return null;

}



function delete_link($usuario, $slug)

{

    $link = user_link($usuario['id'], $slug);

    if (!$link) {

        return 'Link não encontrado.';

    }



    execute_sql('UPDATE urls SET ativo = 0, updated_at = ? WHERE url = ? AND usuario_id = ?', [current_datetime(), $slug, $usuario['id']]);

    log_action('excluir_link', 'urls', $slug, null, $usuario['id']);

    return null;

}



function authorize_password_link($slug)

{

    reset_password_link_attempts($slug);
    $_SESSION['link_access'][$slug] = true;

}



function has_password_link_access($slug)

{

    return !empty($_SESSION['link_access'][$slug]);

}



function password_link_attempt_state($slug)

{

    if (!isset($_SESSION['link_password_attempts']) || !is_array($_SESSION['link_password_attempts'])) {
        $_SESSION['link_password_attempts'] = [];
    }

    $state = $_SESSION['link_password_attempts'][$slug] ?? ['fails' => 0, 'blocked_until' => 0];

    if ((int) $state['blocked_until'] > 0 && (int) $state['blocked_until'] <= time()) {
        $state = ['fails' => 0, 'blocked_until' => 0];
        $_SESSION['link_password_attempts'][$slug] = $state;
    }

    return $state;

}



function reset_password_link_attempts($slug)

{

    if (!isset($_SESSION['link_password_attempts']) || !is_array($_SESSION['link_password_attempts'])) {
        return;
    }

    unset($_SESSION['link_password_attempts'][$slug]);

}



function register_password_link_failure($slug)

{

    $state = password_link_attempt_state($slug);

    if ((int) $state['blocked_until'] > time()) {
        return;
    }

    $state['fails'] = (int) $state['fails'] + 1;

    if ($state['fails'] >= PASSWORD_LINK_MAX_ATTEMPTS) {
        $state['fails'] = PASSWORD_LINK_MAX_ATTEMPTS;
        $state['blocked_until'] = time() + PASSWORD_LINK_LOCK_SECONDS;
    }

    $_SESSION['link_password_attempts'][$slug] = $state;

}



function password_link_lock_remaining($slug)

{

    $state = password_link_attempt_state($slug);
    $remaining = (int) $state['blocked_until'] - time();
    return $remaining > 0 ? $remaining : 0;

}



function is_password_link_locked($slug)

{

    return password_link_lock_remaining($slug) > 0;

}



function password_link_remaining_attempts($slug)

{

    $state = password_link_attempt_state($slug);
    $remaining = PASSWORD_LINK_MAX_ATTEMPTS - (int) $state['fails'];
    return $remaining > 0 ? $remaining : 0;

}



function find_redirect_link($slug)

{

    return fetch_one('SELECT * FROM urls WHERE url = ? AND ativo = 1 LIMIT 1', [$slug]);

}



function register_click($link)

{

    if ((int) $link['tracking_ativo'] !== 1) {

        return;

    }



    $ip = client_ip();

    $ua = client_user_agent();

    $geo = geo_data($ip);

    $utmSource = query('utm_source', '');

    $referer = client_referer();

    $origem = detect_origin_app($utmSource, $referer, $ua);



    execute_sql(

        'INSERT INTO clicks (url, ip, pais, estado, cidade, so, dispositivo, navegador, click_at, referer, user_agent, utm_source, origem_app, categoria_id, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',

        [

            $link['url'],

            $ip,

            $geo['pais'],

            $geo['estado'],

            $geo['cidade'],

            detect_os($ua),

            detect_device($ua),

            detect_browser($ua),

            current_datetime(),

            $referer,

            $ua,

            $utmSource,

            $origem,

            $link['categoria_id'],

            $link['usuario_id'],

        ]

    );

}



function dashboard_summary($usuario, $filters = [])

{

    $params = [$usuario['id']];

    $clickParams = [$usuario['id']];

    $whereUrl = ['u.usuario_id = ? AND u.ativo = 1'];

    $whereClick = ['c.usuario_id = ?'];

    $periodDays = [
        '7d' => 7,
        '30d' => 30,
        '90d' => 90,
    ];

    $activePeriodDays = isset($periodDays[$filters['periodo'] ?? '']) ? $periodDays[$filters['periodo']] : null;

    if ($activePeriodDays !== null) {

        $whereUrl[] = 'u.created_at >= DATE_SUB(NOW(), INTERVAL ' . $activePeriodDays . ' DAY)';

        $whereClick[] = 'c.click_at >= DATE_SUB(NOW(), INTERVAL ' . $activePeriodDays . ' DAY)';

    }



    if (!empty($filters['categoria_id'])) {

        $whereUrl[] = 'u.categoria_id = ?';

        $whereClick[] = 'c.categoria_id = ?';

        $params[] = $filters['categoria_id'];

        $clickParams[] = $filters['categoria_id'];

    }



    if (!empty($filters['app'])) {

        $whereClick[] = 'c.origem_app = ?';

        $clickParams[] = $filters['app'];

    }



    if (!empty($filters['pais'])) {

        $whereClick[] = 'c.pais = ?';

        $clickParams[] = $filters['pais'];

    }



    $links = fetch_one('SELECT COUNT(*) AS total FROM urls u WHERE ' . implode(' AND ', $whereUrl), $params);

    $clicks = fetch_one('SELECT COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick), $clickParams);

    $apps = fetch_all('SELECT origem_app, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY origem_app ORDER BY total DESC', $clickParams);

    $countries = fetch_all('SELECT pais, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY pais ORDER BY total DESC LIMIT 10', $clickParams);

    $byDay = fetch_all('SELECT DATE(c.click_at) AS dia, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY DATE(c.click_at) ORDER BY dia ASC', $clickParams);

    $byWeek = fetch_all('SELECT YEARWEEK(c.click_at, 1) AS semana, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY YEARWEEK(c.click_at, 1) ORDER BY semana ASC', $clickParams);

    $byMonth = fetch_all('SELECT DATE_FORMAT(c.click_at, "%Y-%m") AS mes, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY DATE_FORMAT(c.click_at, "%Y-%m") ORDER BY mes ASC', $clickParams);

    $peak = [];

    if (plan_can('peak_hours', $usuario)) {

        $peak = fetch_all('SELECT HOUR(c.click_at) AS hora, COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $whereClick) . ' GROUP BY HOUR(c.click_at) ORDER BY hora ASC', $clickParams);

    }

    $topLinks = fetch_all(
        'SELECT u.url, u.urldestino, COUNT(c.id) AS total
         FROM urls u
         INNER JOIN clicks c ON c.url = u.url AND c.usuario_id = u.usuario_id
         WHERE ' . implode(' AND ', $whereClick) . ' AND u.ativo = 1 AND u.tracking_ativo = 1
         GROUP BY u.url, u.urldestino
         ORDER BY total DESC
         LIMIT 10',
        $clickParams
    );

    $currentClicks = (int) ($clicks['total'] ?? 0);

    $comparison = [
        'has_period' => $activePeriodDays !== null,
        'current' => $currentClicks,
        'previous' => null,
        'variation' => null,
    ];

    if ($activePeriodDays !== null) {

        $prevWhere = $whereClick;

        $prevWhere[] = 'c.click_at >= DATE_SUB(NOW(), INTERVAL ' . ($activePeriodDays * 2) . ' DAY)';

        $prevWhere[] = 'c.click_at < DATE_SUB(NOW(), INTERVAL ' . $activePeriodDays . ' DAY)';

        $prevClicksRow = fetch_one('SELECT COUNT(*) AS total FROM clicks c WHERE ' . implode(' AND ', $prevWhere), $clickParams);

        $previousClicks = (int) ($prevClicksRow['total'] ?? 0);

        $comparison['previous'] = $previousClicks;

        $comparison['variation'] = $previousClicks > 0
            ? round((($currentClicks - $previousClicks) / $previousClicks) * 100, 1)
            : null;

    }

    $categoryMetrics = [];

    if (plan_can('category_metrics', $usuario)) {

        $categoryMetrics = fetch_all(

            'SELECT COALESCE(cat.nome, "Sem categoria") AS categoria, COUNT(c.id) AS total FROM urls u LEFT JOIN categorias cat ON cat.id = u.categoria_id LEFT JOIN clicks c ON c.url = u.url WHERE u.usuario_id = ? AND u.ativo = 1 GROUP BY COALESCE(cat.nome, "Sem categoria") ORDER BY total DESC',

            [$usuario['id']]

        );

    }



    return [

        'total_links' => (int) ($links['total'] ?? 0),

        'total_clicks' => (int) ($clicks['total'] ?? 0),

        'apps' => $apps,

        'countries' => $countries,

        'by_day' => $byDay,

        'by_week' => $byWeek,

        'by_month' => $byMonth,

        'peak_hours' => $peak,

        'top_links' => $topLinks,

        'comparison' => $comparison,

        'category_metrics' => $categoryMetrics,

    ];

}



function export_clicks_csv($usuario, $filters = [])

{

    $where = ['c.usuario_id = ?'];

    $params = [$usuario['id']];



    if (!empty($filters['categoria_id'])) {

        $where[] = 'c.categoria_id = ?';

        $params[] = $filters['categoria_id'];

    }



    if (!empty($filters['app'])) {

        $where[] = 'c.origem_app = ?';

        $params[] = $filters['app'];

    }



    if (!empty($filters['pais'])) {

        $where[] = 'c.pais = ?';

        $params[] = $filters['pais'];

    }



    if (!empty($filters['slug'])) {

        $where[] = 'c.url = ?';

        $params[] = $filters['slug'];

    }



    if (!empty($filters['periodo'])) {

        $periodMap = [

            '7d' => '7 DAY',

            '30d' => '30 DAY',

            '90d' => '90 DAY',

        ];

        if (isset($periodMap[$filters['periodo']])) {

            $where[] = 'c.click_at >= DATE_SUB(NOW(), INTERVAL ' . $periodMap[$filters['periodo']] . ')';

        }

    }



    return fetch_all(

        'SELECT c.url, u.urldestino, c.ip, c.pais, c.estado, c.cidade, c.so, c.dispositivo, c.navegador, c.referer, c.user_agent, c.utm_source, c.origem_app, c.categoria_id, c.usuario_id, c.click_at FROM clicks c INNER JOIN urls u ON u.url = c.url WHERE ' . implode(' AND ', $where) . ' ORDER BY c.click_at DESC',

        $params

    );

}



function admin_users()

{

    return fetch_all('SELECT * FROM usuarios ORDER BY created_at DESC');

}



function build_admin_users_filters($filters = [])

{

    $where = ['1=1'];
    $params = [];

    if (!empty($filters['plano'])) {
        $where[] = 'u.plano = ?';
        $params[] = $filters['plano'];
    }

    if (!empty($filters['status'])) {
        $where[] = 'u.plano_status = ?';
        $params[] = $filters['status'];
    }

    if (!empty($filters['search'])) {
        $search = '%' . $filters['search'] . '%';
        $where[] = '(u.nome LIKE ? OR u.email LIKE ?)';
        $params[] = $search;
        $params[] = $search;
    }

    return [$where, $params];

}



function count_admin_users($filters = [])

{

    [$where, $params] = build_admin_users_filters($filters);
    $row = fetch_one('SELECT COUNT(*) AS total FROM usuarios u WHERE ' . implode(' AND ', $where), $params);
    return (int) ($row['total'] ?? 0);

}



function admin_users_filtered($filters = [], $limit = 20, $offset = 0)

{

    [$where, $params] = build_admin_users_filters($filters);
    $limit = max(1, (int) $limit);
    $offset = max(0, (int) $offset);

    return fetch_all('SELECT * FROM usuarios u WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset, $params);

}



function build_admin_logs_filters($filters = [])

{

    $where = ['1=1'];
    $params = [];

    if (!empty($filters['acao'])) {
        $where[] = 'l.acao = ?';
        $params[] = $filters['acao'];
    }

    if (!empty($filters['search'])) {
        $search = '%' . $filters['search'] . '%';
        $where[] = '(l.acao LIKE ? OR l.entidade LIKE ? OR l.entidade_id LIKE ? OR u.email LIKE ? OR CAST(l.detalhes AS CHAR) LIKE ?)';
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
    }

    return [$where, $params];

}


function build_click_period_clause($periodo)
{
    $periodMap = [
        '7d' => '7 DAY',
        '30d' => '30 DAY',
        '90d' => '90 DAY',
    ];
    if (!isset($periodMap[$periodo])) {
        return '';
    }
    return ' AND c.click_at >= DATE_SUB(NOW(), INTERVAL ' . $periodMap[$periodo] . ')';
}


function count_link_clicks($usuario, $slug, $periodo = '', $search = '')
{
    $periodClause = build_click_period_clause($periodo);
    $searchClause = '';
    $params = [$usuario['id'], $slug];
    $search = trim((string) $search);
    if ($search !== '') {
        $searchClause = ' AND (
            c.ip LIKE ? OR c.pais LIKE ? OR c.estado LIKE ? OR c.cidade LIKE ? OR
            c.so LIKE ? OR c.dispositivo LIKE ? OR c.navegador LIKE ? OR
            c.referer LIKE ? OR c.user_agent LIKE ? OR c.utm_source LIKE ? OR
            c.origem_app LIKE ? OR c.url LIKE ? OR u.urldestino LIKE ?
        )';
        $pattern = '%' . $search . '%';
        $params = array_merge($params, array_fill(0, 13, $pattern));
    }
    $row = fetch_one(
        'SELECT COUNT(*) AS total
         FROM clicks c
         INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
         WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . $searchClause,
        $params
    );
    return (int) ($row['total'] ?? 0);
}


function list_link_clicks($usuario, $slug, $periodo = '', $limit = 50, $offset = 0, $search = '')
{
    $periodClause = build_click_period_clause($periodo);
    $searchClause = '';
    $params = [$usuario['id'], $slug];
    $search = trim((string) $search);
    if ($search !== '') {
        $searchClause = ' AND (
            c.ip LIKE ? OR c.pais LIKE ? OR c.estado LIKE ? OR c.cidade LIKE ? OR
            c.so LIKE ? OR c.dispositivo LIKE ? OR c.navegador LIKE ? OR
            c.referer LIKE ? OR c.user_agent LIKE ? OR c.utm_source LIKE ? OR
            c.origem_app LIKE ? OR c.url LIKE ? OR u.urldestino LIKE ?
        )';
        $pattern = '%' . $search . '%';
        $params = array_merge($params, array_fill(0, 13, $pattern));
    }
    $limit = max(1, (int) $limit);
    $offset = max(0, (int) $offset);

    return fetch_all(
        'SELECT c.id, c.url, u.urldestino, c.ip, c.pais, c.estado, c.cidade, c.so, c.dispositivo, c.navegador, c.referer, c.user_agent, c.utm_source, c.origem_app, c.categoria_id, c.click_at
         FROM clicks c
         INNER JOIN urls u ON u.url = c.url AND u.usuario_id = c.usuario_id
         WHERE c.usuario_id = ? AND c.url = ? AND u.ativo = 1' . $periodClause . $searchClause . '
         ORDER BY c.click_at DESC
         LIMIT ' . $limit . ' OFFSET ' . $offset,
        $params
    );
}


function admin_logs($filters = [], $limit = 200, $offset = 0)

{

    [$where, $params] = build_admin_logs_filters($filters);
    $limit = max(1, (int) $limit);
    $offset = max(0, (int) $offset);

    return fetch_all(
        'SELECT l.*, u.email FROM logs_sistema l LEFT JOIN usuarios u ON u.id = l.usuario_id WHERE ' . implode(' AND ', $where) . ' ORDER BY l.created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset,
        $params
    );

}


function count_admin_logs($filters = [])

{

    [$where, $params] = build_admin_logs_filters($filters);
    $row = fetch_one('SELECT COUNT(*) AS total FROM logs_sistema l LEFT JOIN usuarios u ON u.id = l.usuario_id WHERE ' . implode(' AND ', $where), $params);
    return (int) ($row['total'] ?? 0);

}


function admin_log_actions()

{

    return fetch_all('SELECT acao FROM logs_sistema WHERE acao IS NOT NULL AND acao <> "" GROUP BY acao ORDER BY acao ASC');

}



function admin_plan_feature_labels()

{

    return [
        'tracking' => 'Links rastreaveis',
        'expiration' => 'Expiracao de link',
        'password' => 'Senha no link',
        'qrcode' => 'Geracao de QR Code',
        'categories' => 'Categorias',
        'custom_slug' => 'Slug personalizada',
        'edit_destination' => 'Editar destino (manter slug)',
        'category_metrics' => 'Metricas por categoria',
        'peak_hours' => 'Pico por horario',
    ];

}


function admin_plan_features()

{

    ensure_plan_features_schema();
    $labels = admin_plan_feature_labels();
    $matrix = load_plan_features_matrix();
    $items = [];

    foreach ($labels as $feature => $label) {
        $items[] = [
            'feature' => $feature,
            'label' => $label,
            'gratis' => !empty($matrix['gratis'][$feature]),
            'premium' => !empty($matrix['premium'][$feature]),
            'is_limit' => false,
        ];
    }

    $items[] = [
        'feature' => 'links_com_acompanhamento',
        'label' => 'Quantidade de links com acompanhamento',
        'gratis' => plan_shared_links_limit('gratis'),
        'premium' => plan_shared_links_limit('premium'),
        'is_limit' => true,
    ];

    return $items;

}


function admin_update_plan_feature($admin, $plano, $feature, $enabled)

{

    $allowedPlans = ['gratis', 'premium'];
    $allowedKeys = ['links_com_acompanhamento', 'links_compartilhados'];
    $allowedFeatures = plan_feature_keys();

    if (!in_array($plano, $allowedPlans, true) || !in_array($feature, $allowedFeatures, true)) {
        return 'Parametros invalidos.';
    }

    ensure_plan_features_schema();
    $active = $enabled ? 1 : 0;
    $now = current_datetime();
    execute_sql(
        'INSERT INTO plano_funcoes (plano, funcao, ativo, updated_at) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE ativo = ?, updated_at = ?',
        [$plano, $feature, $active, $now, $active, $now]
    );

    log_action('alterar_funcao_plano', 'plano_funcoes', $plano . ':' . $feature, ['ativo' => $active], $admin['id']);
    return null;

}


function admin_update_plan_limit($admin, $plano, $chave, $valorBruto)

{

    $allowedPlans = ['gratis', 'premium'];
    $allowedKeys = ['links_com_acompanhamento', 'links_compartilhados'];
    if (!in_array($plano, $allowedPlans, true) || !in_array($chave, $allowedKeys, true)) {
        return 'Parâmetros inválidos.';
    }

    $valor = trim((string) $valorBruto);
    if ($valor === '' || !ctype_digit($valor)) {
        return 'Limite inválido.';
    }

    $limit = (int) $valor;
    ensure_plan_limits_schema();
    $now = current_datetime();
    execute_sql(
        'INSERT INTO plano_limites (plano, chave, valor, updated_at) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE valor = ?, updated_at = ?',
        [$plano, $chave, $limit, $now, $limit, $now]
    );

    log_action('alterar_limite_plano', 'plano_limites', $plano . ':' . $chave, ['valor' => $limit], $admin['id']);
    return null;

}


function admin_update_plan_price($admin, $plano, $rawValue)

{

    if ($plano !== 'premium') {
        return 'Somente premium pode ter valor editado.';
    }

    $cents = parse_money_to_cents($rawValue);
    if ($cents === null) {
        return 'Valor inválido. Use formato 0,00';
    }

    ensure_plan_prices_schema();
    $now = current_datetime();
    execute_sql(
        'INSERT INTO plano_precos (plano, valor_centavos, updated_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE valor_centavos = ?, updated_at = ?',
        [$plano, $cents, $now, $cents, $now]
    );

    $sync = sincronizar_preco_plano_mp($admin['id']);

    if (!$sync['ok'] && MP_PREAPPROVAL_PLAN_ID !== '') {
        return 'Valor salvo localmente, mas nao foi possivel atualizar o preco no Mercado Pago. ' . (string) ($sync['motivo'] ?? '');
    }

    log_action('alterar_preco_plano', 'plano_precos', $plano, ['valor_centavos' => $cents], $admin['id']);
    return null;

}


function admin_update_plan($admin, $userId, $plano, $status)

{

    $allowedPlans = ['gratis', 'premium'];

    $allowedStatus = ['ativo', 'inativo'];



    if (!in_array($plano, $allowedPlans, true) || !in_array($status, $allowedStatus, true)) {

        return 'Parâmetros inválidos.';

    }



    $fim = $plano === 'premium' && $status === 'ativo' ? null : null;

    execute_sql('UPDATE usuarios SET plano = ?, plano_status = ?, plano_origem = ?, plano_inicio = ?, plano_fim = ?, updated_at = ? WHERE id = ?', [$plano, $status, 'manual', current_datetime(), $fim, current_datetime(), $userId]);

    log_action('alterar_plano', 'usuarios', $userId, ['plano' => $plano, 'status' => $status], $admin['id']);

    return null;

}



function mp_api_request($method, $endpoint, $data = null)

{

    $ch = curl_init(MP_API_BASE . $endpoint);

    $headers = [
        'Authorization: Bearer ' . MP_ACCESS_TOKEN,
        'Content-Type: application/json',
        'X-Idempotency-Key: ' . uniqid('', true),
    ];

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => true,
    ];

    if ($data !== null) {
        $options[CURLOPT_POSTFIELDS] = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);

    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $curlError = curl_error($ch);

    curl_close($ch);

    if ($response === false) {
        return ['success' => false, 'http_code' => 0, 'error' => $curlError, 'data' => null];
    }

    $decoded = json_decode((string) $response, true);

    if (is_array($decoded) && MP_ENV === 'sandbox') {
        foreach (['init_point', 'sandbox_init_point'] as $key) {
            if (!empty($decoded[$key])) {
                $decoded[$key] = str_replace('www.mercadopago.com.br', 'sandbox.mercadopago.com.br', $decoded[$key]);
            }
        }
    }

    return [
        'success' => $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'error' => null,
        'data' => is_array($decoded) ? $decoded : ['raw' => $response],
    ];

}



function mp_webhook_signature_valid($xSignature, $xRequestId, $bodyQueryParams)

{

    if (empty(MP_WEBHOOK_SECRET) || $xSignature === '') {

        return false;

    }

    $parts = explode(',', $xSignature);

    $ts = null;

    $hash = null;

    foreach ($parts as $part) {

        $keyValue = explode('=', $part, 2);

        if (count($keyValue) !== 2) {

            continue;

        }

        $key = trim($keyValue[0]);

        $value = trim($keyValue[1]);

        if ($key === 'ts') {

            $ts = $value;

        } elseif ($key === 'v1') {

            $hash = $value;

        }

    }

    if ($ts === null || $hash === null) {

        return false;

    }

    $dataId = '';

    if (isset($bodyQueryParams['data.id'])) {

        $dataId = strtolower((string) $bodyQueryParams['data.id']);

    } elseif (isset($bodyQueryParams['data_id'])) {

        $dataId = strtolower((string) $bodyQueryParams['data_id']);

    }

    $manifest = '';

    if ($dataId !== '') {

        $manifest .= "id:$dataId;";

    }

    if ($xRequestId !== '') {

        $manifest .= "request-id:$xRequestId;";

    }

    $manifest .= "ts:$ts;";

    $expected = hash_hmac('sha256', $manifest, MP_WEBHOOK_SECRET);

    return hash_equals($expected, $hash);

}



function ensure_pagamentos_schema()

{

    static $ready = false;

    if ($ready) {

        return;

    }

    execute_sql(
        'CREATE TABLE IF NOT EXISTS pagamentos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id VARCHAR(36) NOT NULL,
            mp_payment_id BIGINT NULL,
            mp_subscription_id VARCHAR(100) NULL,
            valor_centavos INT NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT "pending",
            meio_pagamento VARCHAR(30) NULL,
            criado_em DATETIME NOT NULL,
            atualizado_em DATETIME NULL,
            INDEX idx_usuario (usuario_id),
            INDEX idx_mp_payment (mp_payment_id),
            INDEX idx_mp_subscription (mp_subscription_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $ready = true;

}



function ensure_assinaturas_schema()

{

    static $ready = false;

    if ($ready) {

        return;

    }

    execute_sql(
        'CREATE TABLE IF NOT EXISTS assinaturas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id VARCHAR(36) NOT NULL,
            mp_preapproval_id VARCHAR(100) NOT NULL,
            payer_email VARCHAR(190) NULL,
            status VARCHAR(30) NOT NULL DEFAULT "pending",
            data_inicio DATE NULL,
            data_fim DATE NULL,
            criado_em DATETIME NOT NULL,
            atualizado_em DATETIME NULL,
            UNIQUE KEY uk_usuario (usuario_id),
            UNIQUE KEY uk_mp_preapproval (mp_preapproval_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $cols = fetch_all('SHOW COLUMNS FROM assinaturas');

    $hasPayerEmail = false;

    foreach ($cols as $c) {

        if (($c['Field'] ?? '') === 'payer_email') {

            $hasPayerEmail = true;

            break;

        }

    }

    if (!$hasPayerEmail) {

        execute_sql('ALTER TABLE assinaturas ADD COLUMN payer_email VARCHAR(190) NULL AFTER mp_preapproval_id');

    }

    $ready = true;

}



function plan_price_float($plan)

{

    return plan_price_cents($plan) / 100;

}



function sincronizar_preco_plano_mp($actorId = null)

{

    $planId = MP_PREAPPROVAL_PLAN_ID;

    if ($planId === '') {

        return ['ok' => false, 'motivo' => 'preapproval_plan_id nao configurado'];

    }

    $amount = round(plan_price_float('premium'), 2);

    $res = mp_api_request('PUT', '/preapproval_plan/' . urlencode($planId), [

        'reason' => 'Seurl Premium - R$ ' . number_format($amount, 2, ',', '.') . '/mes',

        'auto_recurring' => [

            'transaction_amount' => $amount,

            'currency_id' => 'BRL',

        ],

    ]);

    if (!$res['success']) {

        log_action('mp_sincronizar_preco_erro', 'plano_precos', $planId, [

            'valor' => $amount,

            'http_code' => $res['http_code'],

            'error' => $res['error'],

            'data' => $res['data'] ?? null,

        ], $actorId);

        return ['ok' => false, 'motivo' => 'falha ao atualizar preco no mercadopago', 'http_code' => $res['http_code'], 'data' => $res['data'] ?? null];

    }

    log_action('mp_sincronizar_preco', 'plano_precos', $planId, ['valor' => $amount], $actorId);

    return ['ok' => true, 'valor' => $amount];

}



function criar_assinatura_mp($usuario)

{

    ensure_assinaturas_schema();

    $price = plan_price_float('premium');

    if (MP_ENV === 'sandbox' && MP_TEST_PAYER_EMAIL !== '') {

        $payer = MP_TEST_PAYER_EMAIL;

    } else {

        $payer = null;

    }

    $payload = [
        'reason' => 'Seurl Premium - R$ ' . number_format($price, 2, ',', '.') . '/mes',
        'external_reference' => (string) $usuario['id'],
        'auto_recurring' => [
            'frequency' => 1,
            'frequency_type' => 'months',
            'transaction_amount' => $price,
            'currency_id' => 'BRL',
        ],
        'back_url' => app_url('index.php?page=meu-plano'),
        'auto_return' => 'approved',
    ];

    $res = mp_api_request('POST', '/preapproval', $payload);

    if (!$res['success']) {

        log_action('mp_criar_assinatura_erro', 'assinaturas', $usuario['id'], ['http' => $res['http_code'], 'resposta' => $res['data']], $usuario['id']);

        return null;

    }

    $preapprovalId = (string) ($res['data']['id'] ?? '');

    if ($preapprovalId === '') {

        log_action('mp_criar_assinatura_erro', 'assinaturas', $usuario['id'], ['motivo' => 'resposta sem id'], $usuario['id']);

        return null;

    }

    execute_sql(
        'INSERT INTO assinaturas (usuario_id, mp_preapproval_id, payer_email, status, data_inicio, data_fim, criado_em, atualizado_em)
         VALUES (?, ?, ?, "pending", NULL, NULL, ?, ?)
         ON DUPLICATE KEY UPDATE mp_preapproval_id = VALUES(mp_preapproval_id), payer_email = VALUES(payer_email), status = "pending", atualizado_em = ?',
        [$usuario['id'], $preapprovalId, $payer, current_datetime(), current_datetime(), current_datetime()]
    );

    log_action('mp_criar_assinatura', 'assinaturas', $usuario['id'], ['preapproval_id' => $preapprovalId], $usuario['id']);

    return ['init_point' => (string) ($res['data']['init_point'] ?? '')];

}



function ativar_plano_premium($usuario, $mpSubscriptionId = null)

{

    ensure_assinaturas_schema();

    $now = current_datetime();

    execute_sql('UPDATE usuarios SET plano = "premium", plano_status = "ativo", plano_origem = "mercadopago", plano_inicio = ?, plano_fim = NULL, updated_at = ? WHERE id = ?', [$now, $now, $usuario['id']]);

    if ($mpSubscriptionId !== null && $mpSubscriptionId !== '') {

        execute_sql('UPDATE assinaturas SET status = "ativo", data_inicio = ?, atualizado_em = ? WHERE mp_preapproval_id = ?', [date('Y-m-d'), $now, $mpSubscriptionId]);

    }

    log_action('ativar_plano_premium', 'usuarios', $usuario['id'], ['origem' => 'mercadopago'], $usuario['id']);

}



function cancelar_plano_premium($usuario)

{

    $now = current_datetime();

    execute_sql('UPDATE usuarios SET plano = "gratis", plano_status = "ativo", plano_origem = "manual", plano_inicio = NULL, plano_fim = NULL, updated_at = ? WHERE id = ?', [$now, $usuario['id']]);

    execute_sql('UPDATE assinaturas SET status = "cancelada", data_fim = ?, atualizado_em = ? WHERE usuario_id = ?', [date('Y-m-d'), $now, $usuario['id']]);

    log_action('cancelar_plano_premium', 'usuarios', $usuario['id'], ['origem' => 'mercadopago'], $usuario['id']);

}



function registrar_pagamento($usuarioId, $paymentData)

{

    ensure_pagamentos_schema();

    $mpPaymentId = (int) ($paymentData['mp_payment_id'] ?? 0);

    $subId = (string) ($paymentData['mp_subscription_id'] ?? '');

    $existing = null;

    if ($mpPaymentId > 0) {

        $existing = fetch_one('SELECT id FROM pagamentos WHERE mp_payment_id = ? LIMIT 1', [$mpPaymentId]);

    }

    if ($existing) {

        execute_sql('UPDATE pagamentos SET status = ?, meio_pagamento = ?, atualizado_em = ? WHERE id = ?', [$paymentData['status'] ?? 'pending', $paymentData['meio_pagamento'] ?? null, current_datetime(), $existing['id']]);

        log_action('pagamento_atualizado', 'pagamentos', (int) $existing['id'], [
            'status' => $paymentData['status'] ?? 'pending',
            'valor_centavos' => (int) ($paymentData['valor_centavos'] ?? 0),
            'meio_pagamento' => $paymentData['meio_pagamento'] ?? null,
            'mp_payment_id' => (int) ($paymentData['mp_payment_id'] ?? 0),
        ], $usuarioId);

        return (int) $existing['id'];

    }

    execute_sql(
        'INSERT INTO pagamentos (usuario_id, mp_payment_id, mp_subscription_id, valor_centavos, status, meio_pagamento, criado_em, atualizado_em)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $usuarioId,
            $mpPaymentId > 0 ? $mpPaymentId : null,
            $subId !== '' ? $subId : null,
            (int) ($paymentData['valor_centavos'] ?? 0),
            $paymentData['status'] ?? 'pending',
            $paymentData['meio_pagamento'] ?? null,
            current_datetime(),
            current_datetime(),
        ]
    );

    $newPaymentId = (int) db()->lastInsertId();

    log_action('pagamento', 'pagamentos', $newPaymentId, [
        'status' => $paymentData['status'] ?? 'pending',
        'valor_centavos' => (int) ($paymentData['valor_centavos'] ?? 0),
        'meio_pagamento' => $paymentData['meio_pagamento'] ?? null,
        'mp_payment_id' => $mpPaymentId > 0 ? $mpPaymentId : null,
        'mp_subscription_id' => $subId !== '' ? $subId : null,
    ], $usuarioId);

    return $newPaymentId;

}



function listar_pagamentos($usuarioId)

{

    ensure_pagamentos_schema();

    return fetch_all('SELECT * FROM pagamentos WHERE usuario_id = ? ORDER BY criado_em DESC LIMIT 50', [$usuarioId]);

}



function usuario_por_mp_preapproval($mpPreapprovalId)

{

    $assinatura = fetch_one('SELECT usuario_id FROM assinaturas WHERE mp_preapproval_id = ? LIMIT 1', [$mpPreapprovalId]);

    if (!$assinatura) {

        return null;

    }

    return fetch_one('SELECT * FROM usuarios WHERE id = ? LIMIT 1', [$assinatura['usuario_id']]);

}



function processar_webhook_mp($body)

{

    ensure_pagamentos_schema();

    ensure_assinaturas_schema();

    $type = (string) ($body['type'] ?? ($body['topic'] ?? ''));

    $typeNormalized = $type;

    if (strpos($typeNormalized, 'subscription_') === 0) {

        $typeNormalized = substr($typeNormalized, strlen('subscription_'));

    }

    $type = $typeNormalized;

    $resourceId = (string) ($body['data']['id'] ?? '');

    if ($resourceId === '') {

        return ['ok' => false, 'motivo' => 'recurso sem id'];

    }

    if (in_array($type, ['preapproval_plan', 'preapproval_plan.update'], true)) {

        return ['ok' => true, 'motivo' => 'evento de plano ignorado'];

    }

    if ($type === 'payment' || $type === 'payment.update') {

        $res = mp_api_request('GET', '/v1/payments/' . urlencode($resourceId));

        if (!$res['success']) {

            return ['ok' => false, 'motivo' => 'falha ao consultar pagamento'];

        }

        $p = $res['data'];

        $externalReference = (string) ($p['external_reference'] ?? '');

        $usuario = null;

        if ($externalReference !== '') {

            $usuario = fetch_one('SELECT * FROM usuarios WHERE id = ? LIMIT 1', [$externalReference]);

        }

        if (!$usuario) {

            $payerEmail = (string) ($p['payer']['email'] ?? '');

            if ($payerEmail !== '') {

                $usuario = fetch_one('SELECT * FROM usuarios WHERE email = ? LIMIT 1', [$payerEmail]);

            }

        }

        if (!$usuario) {

            $subId = (string) ($p['point_of_interaction']['transaction_data']['subscription_id'] ?? '');

            if ($subId !== '') {

                $usuario = usuario_por_mp_preapproval($subId);

            }

        }

        if (!$usuario) {

            return ['ok' => false, 'motivo' => 'usuario nao encontrado'];

        }

        $valor = round(((float) ($p['transaction_amount'] ?? 0)) * 100);

        $meio = (string) ($p['payment_method']['id'] ?? ($p['payment_method_id'] ?? ''));

        $statusMp = (string) ($p['status'] ?? '');

        $statusLocal = $statusMp;

        $subId = (string) ($p['point_of_interaction']['transaction_data']['subscription_id'] ?? '');

        registrar_pagamento($usuario['id'], [
            'mp_payment_id' => (int) ($p['id'] ?? 0),
            'mp_subscription_id' => $subId !== '' ? $subId : $resourceId,
            'valor_centavos' => $valor,
            'status' => $statusLocal,
            'meio_pagamento' => $meio,
        ]);

        if ($statusMp === 'approved') {

            ativar_plano_premium($usuario);

        } elseif (in_array($statusMp, ['cancelled', 'rejected', 'refunded', 'charged_back'], true)) {

            $current = current_plan($usuario);

            if ($current === 'premium') {

                $pagamentosAtivos = fetch_one('SELECT COUNT(*) AS total FROM pagamentos WHERE usuario_id = ? AND status = "approved"', [$usuario['id']]);

                if ((int) ($pagamentosAtivos['total'] ?? 0) === 0) {

                    cancelar_plano_premium($usuario);

                }

            }

        }

        return ['ok' => true, 'usuario' => $usuario['id'], 'status' => $statusLocal];

    }

    if ($type === 'preapproval' || $type === 'preapproval.update' || $type === 'authorized_payment' || $type === 'authorized_payment.update') {

        $endpoint = $type === 'preapproval' || $type === 'preapproval.update'
            ? '/preapproval/' . urlencode($resourceId)
            : '/authorized_payments/' . urlencode($resourceId);

        $res = mp_api_request('GET', $endpoint);

        if (!$res['success']) {

            return ['ok' => false, 'motivo' => 'falha ao consultar preapproval'];

        }

        $p = $res['data'];

        $externalReference = (string) ($p['external_reference'] ?? '');

        $usuario = null;

        if ($externalReference !== '') {

            $usuario = fetch_one('SELECT * FROM usuarios WHERE id = ? LIMIT 1', [$externalReference]);

        }

        if (!$usuario) {

            $payerEmail = (string) ($p['payer_email'] ?? ($p['payer']['email'] ?? ''));

            if ($payerEmail !== '') {

                $usuario = fetch_one('SELECT * FROM usuarios WHERE email = ? LIMIT 1', [$payerEmail]);

            }

        }

        if (!$usuario) {

            if ($type === 'authorized_payment' || $type === 'authorized_payment.update') {

                $preapprovalId = (string) ($p['preapproval_id'] ?? '');

                if ($preapprovalId !== '') {

                    $usuario = usuario_por_mp_preapproval($preapprovalId);

                }

            }

            if (!$usuario) {

                $usuario = usuario_por_mp_preapproval($resourceId);

            }

        }

        if (!$usuario) {

            return ['ok' => false, 'motivo' => 'usuario nao encontrado'];

        }

        $mpSubscriptionId = ($type === 'authorized_payment' || $type === 'authorized_payment.update')
            ? (string) ($p['preapproval_id'] ?? $resourceId)
            : $resourceId;

        if ($type === 'preapproval' || $type === 'preapproval.update' || $type === 'authorized_payment' || $type === 'authorized_payment.update') {

            execute_sql(
                'INSERT INTO assinaturas (usuario_id, mp_preapproval_id, status, data_inicio, data_fim, criado_em, atualizado_em)
                 VALUES (?, ?, "pending", NULL, NULL, ?, ?)
                 ON DUPLICATE KEY UPDATE mp_preapproval_id = VALUES(mp_preapproval_id), status = "pending", atualizado_em = ?',
                [$usuario['id'], $mpSubscriptionId, current_datetime(), current_datetime(), current_datetime()]
            );

        }

        $statusMp = (string) ($p['status'] ?? '');

        $statusPagamento = ($type === 'authorized_payment' || $type === 'authorized_payment.update')
            ? (string) ($p['payment']['status'] ?? $statusMp)
            : $statusMp;

        if ($statusMp === 'authorized' || $statusPagamento === 'approved') {

            ativar_plano_premium($usuario, $mpSubscriptionId);

        } elseif (in_array($statusMp, ['cancelled', 'paused', 'processed'], true)) {

            $current = current_plan($usuario);

            if ($current === 'premium') {

                $pagamentosAtivos = fetch_one('SELECT COUNT(*) AS total FROM pagamentos WHERE usuario_id = ? AND status = "approved"', [$usuario['id']]);

                if ((int) ($pagamentosAtivos['total'] ?? 0) === 0) {

                    cancelar_plano_premium($usuario);

                }

            }

        }

        return ['ok' => true, 'usuario' => $usuario['id'], 'status' => $statusMp];

    }

    return ['ok' => false, 'motivo' => 'tipo nao tratado: ' . $type];

}


