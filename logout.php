<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validStoreToken()) {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
    session_regenerate_id(true);
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}
header('Location: login.php');
exit;
