<?php
session_start();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

$cookies_to_clear = ['bg_color', 'visits'];
foreach ($cookies_to_clear as $name) {
    setcookie($name, '', time() - 42000, '/');
    unset($_COOKIE[$name]);
}

header('Location: index.php');
exit;
