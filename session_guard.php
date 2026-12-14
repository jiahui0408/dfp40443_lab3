<<<<<<< HEAD
<?php
const TIMEOUT = 900; // 15 minutes, in seconds
date_default_timezone_set('Asia/Kuala_Lumpur');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function end_session(): void
{
    $_SESSION = [];
    session_unset();

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'] ?: '/',
            $params['domain'] ?? '',
            (bool)$params['secure'],
            (bool)$params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > TIMEOUT) {
        end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
=======
<?php
const TIMEOUT = 900; // 15 minutes, in seconds
date_default_timezone_set('Asia/Kuala_Lumpur');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function end_session(): void
{
    $_SESSION = [];
    session_unset();

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'] ?: '/',
            $params['domain'] ?? '',
            (bool)$params['secure'],
            (bool)$params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > TIMEOUT) {
        end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
>>>>>>> 3a619cfda06ef658c85322d489a71357d668a767
}