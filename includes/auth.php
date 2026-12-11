<?php
function startStoreSession()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(array(
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax'
        ));
        session_start();
    }
    if (empty($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }
}

function storeDatabase()
{
    $host = getenv('GIFTSTORE_DB_HOST') ?: 'localhost';
    $name = getenv('GIFTSTORE_DB_NAME');
    $user = getenv('GIFTSTORE_DB_USER');
    if (!$name || !$user) {
        return null;
    }
    try {
        return new PDO('mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4', $user, getenv('GIFTSTORE_DB_PASS') ?: '', array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ));
    } catch (PDOException $exception) {
        error_log('Gift Store database connection failed.');
        return null;
    }
}

function validStoreToken()
{
    return isset($_POST['form_token'], $_SESSION['form_token']) && is_string($_POST['form_token'])
        && hash_equals($_SESSION['form_token'], $_POST['form_token']);
}

function signInStoreUser($user)
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}

function escapeStoreText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
