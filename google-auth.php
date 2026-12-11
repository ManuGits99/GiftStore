<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
$mode = ($_GET['mode'] ?? '') === 'signup' ? 'signup' : 'login';
$clientId = getenv('GIFTSTORE_GOOGLE_CLIENT_ID');
$redirectUri = getenv('GIFTSTORE_GOOGLE_REDIRECT_URI');
if (!$clientId || !$redirectUri || !getenv('GIFTSTORE_GOOGLE_CLIENT_SECRET')) {
    $_SESSION['auth_message'] = 'Google sign-in is not configured yet.';
    header('Location: ' . $mode . '.php');
    exit;
}
$_SESSION['google_state'] = bin2hex(random_bytes(32));
$_SESSION['google_verifier'] = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
$_SESSION['google_mode'] = $mode;
$_SESSION['google_started'] = time();
$challenge = rtrim(strtr(base64_encode(hash('sha256', $_SESSION['google_verifier'], true)), '+/', '-_'), '=');
$query = http_build_query(array(
    'client_id' => $clientId,
    'redirect_uri' => $redirectUri,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $_SESSION['google_state'],
    'code_challenge' => $challenge,
    'code_challenge_method' => 'S256'
));
header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $query);
exit;
