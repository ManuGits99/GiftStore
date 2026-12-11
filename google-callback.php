<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
$mode = ($_SESSION['google_mode'] ?? '') === 'signup' ? 'signup' : 'login';
$state = $_SESSION['google_state'] ?? '';
$verifier = $_SESSION['google_verifier'] ?? '';
$started = $_SESSION['google_started'] ?? 0;
unset($_SESSION['google_state'], $_SESSION['google_verifier'], $_SESSION['google_mode'], $_SESSION['google_started']);

function googleRequest($url, $postFields = null, $accessToken = '')
{
    if (!function_exists('curl_init')) return null;
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 15);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, false);
    if ($postFields !== null) {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postFields));
    }
    if ($accessToken !== '') {
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $accessToken));
    }
    $response = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    return $status === 200 && is_string($response) ? json_decode($response, true) : null;
}

$error = 'Google sign-in could not be completed. Please try again.';
if ($state !== '' && isset($_GET['state'], $_GET['code']) && is_string($_GET['state']) && is_string($_GET['code'])
    && hash_equals($state, $_GET['state']) && time() - $started < 600) {
    $tokens = googleRequest('https://oauth2.googleapis.com/token', array(
        'code' => $_GET['code'],
        'client_id' => getenv('GIFTSTORE_GOOGLE_CLIENT_ID'),
        'client_secret' => getenv('GIFTSTORE_GOOGLE_CLIENT_SECRET'),
        'redirect_uri' => getenv('GIFTSTORE_GOOGLE_REDIRECT_URI'),
        'grant_type' => 'authorization_code',
        'code_verifier' => $verifier
    ));
    $profile = !empty($tokens['access_token']) ? googleRequest('https://openidconnect.googleapis.com/v1/userinfo', null, $tokens['access_token']) : null;
    $database = storeDatabase();
    if ($database && !empty($profile['sub']) && !empty($profile['email']) && ($profile['email_verified'] ?? false) === true
        && filter_var($profile['email'], FILTER_VALIDATE_EMAIL) && strlen($profile['email']) <= 190) {
        try {
            $statement = $database->prepare('SELECT id, name FROM users WHERE google_subject = ? LIMIT 1');
            $statement->execute(array($profile['sub']));
            $user = $statement->fetch();
            if (!$user && $mode === 'signup') {
                $name = substr(trim((string) ($profile['name'] ?? 'Google user')), 0, 120) ?: 'Google user';
                $statement = $database->prepare('INSERT INTO users (name, email, google_subject) VALUES (?, ?, ?)');
                $statement->execute(array($name, strtolower($profile['email']), $profile['sub']));
                $user = array('id' => $database->lastInsertId(), 'name' => $name);
            }
            if ($user) {
                signInStoreUser($user);
                header('Location: account.php');
                exit;
            }
            $error = 'This Google account is not registered. Please sign up first.';
        } catch (PDOException $exception) {
            $error = $exception->getCode() === '23000' ? 'An account with this email already exists. Please use your existing sign-in method.' : 'Google sign-in is temporarily unavailable.';
        }
    }
}
$_SESSION['auth_message'] = $error;
header('Location: ' . $mode . '.php');
exit;
