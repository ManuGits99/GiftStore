<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/push.php';
startStoreSession();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SERVER['HTTP_X_CSRF_TOKEN'])
    || !hash_equals($_SESSION['form_token'], (string) $_SERVER['HTTP_X_CSRF_TOKEN'])) {
    http_response_code(403);
    echo json_encode(array('ok' => false));
    exit;
}

$request = json_decode(file_get_contents('php://input', false, null, 0, 8193), true);
if (is_array($request) && ($request['action'] ?? '') === 'unsubscribe' && validPushEndpoint($request['endpoint'] ?? null)) {
    $database = storeDatabase();
    if ($database) {
        try {
            $database->prepare('DELETE FROM push_subscriptions WHERE endpoint_hash = ?')->execute(array(hash('sha256', $request['endpoint'])));
            echo json_encode(array('ok' => true));
            exit;
        } catch (PDOException $exception) {
            error_log('Gift Store push subscription could not be removed.');
        }
    }
    http_response_code(503);
    echo json_encode(array('ok' => false));
    exit;
}

if (!is_array($request) || !isset($request['endpoint'], $request['keys']['p256dh'], $request['keys']['auth'])
    || !validPushEndpoint($request['endpoint']) || !is_string($request['keys']['p256dh'])
    || !is_string($request['keys']['auth']) || !preg_match('/\A[A-Za-z0-9_-]{87}\z/', $request['keys']['p256dh'])
    || !preg_match('/\A[A-Za-z0-9_-]{22}\z/', $request['keys']['auth'])) {
    http_response_code(400);
    echo json_encode(array('ok' => false));
    exit;
}

$database = storeDatabase();
if (!$database) {
    http_response_code(503);
    echo json_encode(array('ok' => false));
    exit;
}

try {
    $statement = $database->prepare('INSERT INTO push_subscriptions (endpoint_hash, endpoint, public_key, auth_secret, user_id) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE endpoint = VALUES(endpoint), public_key = VALUES(public_key), auth_secret = VALUES(auth_secret), user_id = VALUES(user_id)');
    $statement->execute(array(hash('sha256', $request['endpoint']), $request['endpoint'], $request['keys']['p256dh'], $request['keys']['auth'], $_SESSION['user_id'] ?? null));
    echo json_encode(array('ok' => true));
} catch (PDOException $exception) {
    error_log('Gift Store push subscription could not be saved.');
    http_response_code(503);
    echo json_encode(array('ok' => false));
}
